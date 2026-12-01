<?php

declare(strict_types=1);

namespace Art4\RectorBcLibrary\Rector;

use Art4\RectorBcLibrary\Guard\BackwardCompatibleClassMethodReturnTypeOverrideGuard;
use Art4\RectorBcLibrary\Guard\BackwardCompatibleParameterTypeOverrideGuard;
use Art4\RectorBcLibrary\Guard\BackwardCompatiblePropertyTypeOverrideGuard;
use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use Rector\Config\RectorConfig;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Contract\Rector\RectorInterface;
use Rector\Rector\AbstractRector;
use Rector\ValueObject\PhpVersion;
use Rector\VersionBonding\Contract\MinPhpVersionInterface;
use Rector\VersionBonding\PhpVersionedFilter;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

final class BackwardCompatibleRector extends AbstractRector implements MinPhpVersionInterface, ConfigurableRectorInterface
{
    /** Option: treat classes with the "@final" docblock tag like "final" classes, default false */
    public const TREAT_FINAL_ANNOTATION_AS_FINAL = 'treat_final_annotation_as_final';

    public const GUARD_RETURN_TYPE = 'returnType';
    public const GUARD_PARAM_TYPE = 'paramType';
    public const GUARD_PARAM_TYPE_ON_CLASS = 'paramTypeOnClass';
    public const GUARD_PROPERTY_TYPE = 'propertyType';

    /** @var array<class-string, array{original_rector_class: class-string<RectorInterface>, guard: string}> */
    private static array $ruleConfigs = [];

    private static ?RectorConfig $container = null;

    /**
     * Whether an original rule is active for the configured target PHP version,
     * decided once per original class: the version is constant during a run.
     *
     * @var array<class-string, bool>
     */
    private $activeOriginals = [];

    /** @var bool */
    private $treatFinalAnnotationAsFinal = false;

    /** @var BackwardCompatibleClassMethodReturnTypeOverrideGuard */
    private $classMethodReturnTypeOverrideGuard;
    /** @var BackwardCompatibleParameterTypeOverrideGuard */
    private $parameterTypeOverrideGuard;
    /** @var BackwardCompatiblePropertyTypeOverrideGuard */
    private $propertyTypeOverrideGuard;

    public function __construct(
        BackwardCompatibleClassMethodReturnTypeOverrideGuard $classMethodReturnTypeOverrideGuard,
        BackwardCompatibleParameterTypeOverrideGuard $parameterTypeOverrideGuard,
        BackwardCompatiblePropertyTypeOverrideGuard $propertyTypeOverrideGuard
    ) {
        $this->classMethodReturnTypeOverrideGuard = $classMethodReturnTypeOverrideGuard;
        $this->parameterTypeOverrideGuard = $parameterTypeOverrideGuard;
        $this->propertyTypeOverrideGuard = $propertyTypeOverrideGuard;
    }

    /**
     * @param mixed[] $configuration
     */
    public function configure(array $configuration): void
    {
        $unknownKeys = array_diff(array_keys($configuration), [self::TREAT_FINAL_ANNOTATION_AS_FINAL]);

        if ($unknownKeys !== []) {
            throw new \InvalidArgumentException(\sprintf(
                'Unknown configuration key "%s" for %s',
                implode('", "', $unknownKeys),
                self::class
            ));
        }

        $treatFinalAnnotationAsFinal = \array_key_exists(self::TREAT_FINAL_ANNOTATION_AS_FINAL, $configuration)
            ? $configuration[self::TREAT_FINAL_ANNOTATION_AS_FINAL]
            : false;

        if (! \is_bool($treatFinalAnnotationAsFinal)) {
            throw new \InvalidArgumentException(\sprintf(
                'The configuration "%s" of %s must be a boolean',
                self::TREAT_FINAL_ANNOTATION_AS_FINAL,
                self::class
            ));
        }

        // Kept here and passed to the guards: the container shares the guard instances
        $this->treatFinalAnnotationAsFinal = $treatFinalAnnotationAsFinal;
    }

    /**
     * @param class-string<RectorInterface> $originalRectorClass
     */
    public static function addRuleConfiguration(string $originalRectorClass, string $guard): void
    {
        self::$ruleConfigs[$originalRectorClass] = [
            'original_rector_class' => $originalRectorClass,
            'guard' => $guard,
        ];
    }

    /** @return array<class-string, array{original_rector_class: class-string<RectorInterface>, guard: string}> */
    public static function getRuleConfigurations(): array
    {
        return self::$ruleConfigs;
    }

    public static function clearRuleConfigurations(): void
    {
        self::$ruleConfigs = [];
    }

    public static function setContainer(RectorConfig $container): void
    {
        self::$container = $container;
    }

    public static function clearContainer(): void
    {
        self::$container = null;
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Backward-compatible wrapper for Rector type-declaration rules.',
            []
        );
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [ClassMethod::class, Class_::class, Function_::class, Closure::class, ArrowFunction::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (self::$container === null) {
            return null;
        }

        foreach (self::$ruleConfigs as $config) {
            $originalRector = $this->resolveOriginalRector($config['original_rector_class']);

            if ($originalRector === null) {
                continue;
            }

            if (! $this->isOriginalActive($originalRector)) {
                continue;
            }

            if (! $this->nodeMatchesOriginalTypes($node, $originalRector)) {
                continue;
            }

            $result = $this->processWithGuard($node, $originalRector, $config['guard']);

            if ($result !== null) {
                return $result;
            }
        }

        return null;
    }

    /**
     * The lowest minimum version of all wrapped rules. Rector would drop the
     * whole wrapper for a lower target version; which original runs is decided
     * by isOriginalActive().
     */
    public function provideMinPhpVersion(): int
    {
        return PhpVersion::PHP_70;
    }

    /**
     * Rector only runs a rule whose minimum PHP version (MinPhpVersionInterface)
     * fits the target version. The wrapper calls the original directly, so it has
     * to apply the same filter itself, otherwise e.g. ReturnNeverTypeRector adds
     * ": never" to a project that targets PHP 7.4.
     */
    public function isOriginalActive(RectorInterface $originalRector): bool
    {
        $class = \get_class($originalRector);

        if (! isset($this->activeOriginals[$class])) {
            $this->activeOriginals[$class] = $this->resolvePhpVersionedFilter()->filter([$originalRector]) !== [];
        }

        return $this->activeOriginals[$class];
    }

    private function resolvePhpVersionedFilter(): PhpVersionedFilter
    {
        if (self::$container === null) {
            throw new \LogicException('The container must be set before the wrapper runs.');
        }

        /** @var PhpVersionedFilter $filter */
        $filter = self::$container->make(PhpVersionedFilter::class);

        return $filter;
    }

    /** @param class-string<RectorInterface> $class */
    private function resolveOriginalRector(string $class): ?RectorInterface
    {
        if (self::$container === null) {
            return null;
        }

        if (! class_exists($class)) {
            return null;
        }

        // Skip deprecated rectors that throw ShouldNotHappenException in refactor()
        if (is_a($class, \Rector\Configuration\Deprecation\Contract\DeprecatedInterface::class, true)) {
            return null;
        }

        /** @var RectorInterface $instance */
        $instance = self::$container->make($class);

        return $instance;
    }

    private function nodeMatchesOriginalTypes(Node $node, RectorInterface $originalRector): bool
    {
        foreach ($originalRector->getNodeTypes() as $nodeType) {
            if ($node instanceof $nodeType) {
                return true;
            }
        }

        return false;
    }

    private function processWithGuard(Node $node, RectorInterface $originalRector, string $guard): ?Node
    {
        switch ($guard) {
            case self::GUARD_RETURN_TYPE:
                if ($node instanceof ClassMethod && $this->classMethodReturnTypeOverrideGuard->shouldSkipClassMethod($node, $this->treatFinalAnnotationAsFinal)) {
                    return null;
                }

                // The sentinel types must never survive an exception thrown by the original rule
                try {
                    // Rector >= 2.8 moved some rules from ClassMethod to class-level nodes
                    if ($node instanceof ClassLike) {
                        $this->classMethodReturnTypeOverrideGuard->protectMethodsIfNeeded($node, $this->treatFinalAnnotationAsFinal);
                    }

                    /** @var ?Node $result */
                    $result = $originalRector->refactor($node);

                    return $result;
                } finally {
                    if ($node instanceof ClassLike) {
                        $this->classMethodReturnTypeOverrideGuard->unprotectMethods($node);
                    }
                }

            case self::GUARD_PARAM_TYPE:
                try {
                    if ($node instanceof ClassMethod) {
                        $this->parameterTypeOverrideGuard->protectParametersIfNeeded($node, $this->treatFinalAnnotationAsFinal);
                    }

                    /** @var ?Node $return */
                    $return = $originalRector->refactor($node);

                    return $return;
                } finally {
                    if ($node instanceof ClassMethod) {
                        $this->parameterTypeOverrideGuard->unprotectParameters($node);
                    }
                }

            case self::GUARD_PARAM_TYPE_ON_CLASS:
                try {
                    if ($node instanceof Class_) {
                        foreach ($node->getMethods() as $method) {
                            $this->parameterTypeOverrideGuard->protectParametersIfNeeded($method, $this->treatFinalAnnotationAsFinal);
                        }
                    }

                    /** @var ?Node $return */
                    $return = $originalRector->refactor($node);

                    return $return;
                } finally {
                    if ($node instanceof Class_) {
                        foreach ($node->getMethods() as $method) {
                            $this->parameterTypeOverrideGuard->unprotectParameters($method);
                        }
                    }
                }

            case self::GUARD_PROPERTY_TYPE:
                try {
                    if ($node instanceof Class_) {
                        $this->propertyTypeOverrideGuard->protectPropertiesIfNeeded($node);
                    }

                    /** @var ?Node $return */
                    $return = $originalRector->refactor($node);

                    return $return;
                } finally {
                    if ($node instanceof Class_) {
                        $this->propertyTypeOverrideGuard->unprotectProperties($node);
                    }
                }
        }

        /** @var ?Node $result */
        $result = $originalRector->refactor($node);

        return $result;
    }
}
