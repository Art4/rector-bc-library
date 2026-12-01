<?php

declare(strict_types=1);

namespace Art4\RectorBcLibrary;

use Art4\RectorBcLibrary\Rector\BackwardCompatibleRector;

final class Set
{
    /**
     * Path to this package's Rector config.
     *
     * Use this constant in consumer projects to import the set:
     *
     *   RectorConfig::configure()
     *     ->withSets([\Art4\RectorBcLibrary\Set::BC_TYPE_DECLARATION])
     *   ;
     */
    public const BC_TYPE_DECLARATION = __DIR__ . '/../config/set/bc-type-declaration.php';

    /**
     * Explicit allowlist of type-declaration rules that are safe to pass through
     * without backward-compatibility wrapping. Each rule has been reviewed and
     * confirmed to be BC-safe (function/closure scope, private-only, test-only,
     * framework-specific, or has its own guard).
     *
     * Filtered to rules that exist in the installed Rector version: unlike
     * getRuleGuardMap() (resolved defensively via class_exists() in
     * BackwardCompatibleRector::resolveOriginalRector()), this list is passed
     * straight to RectorConfig::rules() by config/set/bc-type-declaration.php,
     * which throws on an unknown class. A rule reviewed here may not exist yet
     * on an older Rector release the consumer has installed.
     *
     * Rules deprecated in the installed Rector version (DeprecatedInterface) are
     * filtered out too: Rector warns on every run for each registered deprecated
     * rule, and a deprecated rule no longer changes any code anyway.
     *
     * To get the full set of backward-compatible rules, import the set config:
     *
     *   RectorConfig::configure()
     *     ->withSets([\Art4\RectorBcLibrary\Set::BC_TYPE_DECLARATION])
     *   ;
     *
     * @return array<class-string<\Rector\Contract\Rector\RectorInterface>>
     */
    public static function getTypeDeclarationRules(): array
    {
        // class_exists() proves the entries are rule classes, but static analysis can't see through the string literals
        /** @var array<class-string<\Rector\Contract\Rector\RectorInterface>> $rules */
        $rules = array_values(array_filter(
            self::REVIEWED_SAFE_RULES,
            static fn(string $rule): bool => class_exists($rule)
                && ! self::isDeprecated($rule)
                && self::isInTypeDeclarationLevel($rule)
        ));

        return $rules;
    }

    /**
     * Separate method so static analysis doesn't resolve the result for the
     * Rector version it happens to run against.
     */
    private static function isDeprecated(string $rule): bool
    {
        return is_a($rule, \Rector\Configuration\Deprecation\Contract\DeprecatedInterface::class, true);
    }

    /**
     * The set must not add more rules than the Rector set it replaces: a rule that
     * the installed Rector version does not count to its type declaration level is left out.
     * Separate method for the same reason as isDeprecated().
     */
    private static function isInTypeDeclarationLevel(string $rule): bool
    {
        return \in_array($rule, \Rector\Config\Level\TypeDeclarationLevel::RULES, true);
    }

    /**
     * Rules that don't exist in every supported Rector version are written as
     * string literals instead of ::class, so static analysis against an older
     * Rector doesn't report them as unknown classes.
     *
     * @var array<string>
     */
    private const REVIEWED_SAFE_RULES = [
        // Group A: Function/Closure scope only — no class method/property risk
        \Rector\TypeDeclaration\Rector\Closure\AddClosureVoidReturnTypeWhereNoReturnRector::class,
        \Rector\TypeDeclaration\Rector\Function_\AddFunctionVoidReturnTypeWhereNoReturnRector::class,
        \Rector\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector::class,
        \Rector\TypeDeclaration\Rector\Closure\AddClosureNeverReturnTypeRector::class,
        \Rector\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector::class,
        \Rector\TypeDeclaration\Rector\Closure\ClosureReturnTypeFromAssertInstanceOfRector::class,
        \Rector\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeForArrayMapRector::class,
        \Rector\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeForArrayReduceRector::class,
        \Rector\TypeDeclaration\Rector\FuncCall\AddArrowFunctionParamArrayWhereDimFetchRector::class,
        \Rector\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromVariableCallRector::class,
        \Rector\TypeDeclaration\Rector\FunctionLike\AddClosureParamTypeFromIterableMethodCallRector::class,
        \Rector\TypeDeclaration\Rector\FuncCall\AddArrayFunctionClosureParamTypeRector::class,
        \Rector\TypeDeclaration\Rector\FuncCall\AddArrayAnyAllClosureParamTypeRector::class,
        \Rector\TypeDeclaration\Rector\FuncCall\NarrowArrayAnyAllNullableParamTypeRector::class,
        // Group B: Private methods only — no external contract
        \Rector\TypeDeclaration\Rector\ClassMethod\PrivateMethodReturnTypeFromStrictNewArrayRector::class,
        // Group C: Test/infrastructure-specific context (restricted scope)
        \Rector\TypeDeclaration\Rector\Class_\AddTestsVoidReturnTypeWhereNoReturnRector::class,
        'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ReturnTypeFromMockObjectRector', // Rector < 2.8
        'Rector\\TypeDeclaration\\Rector\\Class_\\ReturnTypeFromMockObjectRector', // Rector >= 2.8
        \Rector\TypeDeclaration\Rector\Class_\TypedPropertyFromCreateMockAssignRector::class,
        \Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector::class,
        \Rector\TypeDeclaration\Rector\Class_\TypedPropertyFromContainerGetSetUpRector::class,
        \Rector\TypeDeclaration\Rector\Class_\TypedPropertyFromGetRepositorySetUpRector::class,
        \Rector\TypeDeclaration\Rector\Class_\TypedPropertyFromDocblockSetUpDefinedRector::class,
        \Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictSetUpRector::class,
        \Rector\TypeDeclaration\Rector\Class_\TypedStaticPropertyInBehatContextRector::class,
        \Rector\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector::class,
        \Rector\Symfony\CodeQuality\Rector\ClassMethod\ResponseReturnTypeControllerActionRector::class,
        // Group D: Property type adders with their own guards (private-only or MakePropertyTypedGuard)
        \Rector\TypeDeclaration\Rector\Class_\MergeDateTimePropertyTypeDeclarationRector::class,
        \Rector\TypeDeclaration\Rector\Class_\PropertyTypeFromStrictSetterGetterRector::class,
        \Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector::class,
        \Rector\TypeDeclaration\Rector\Class_\ObjectTypedPropertyFromJMSSerializerAttributeTypeRector::class,
        \Rector\TypeDeclaration\Rector\Class_\ScalarTypedPropertyFromJMSSerializerAttributeTypeRector::class,
        // Group E: Param/Return type adders that are safe (private-only, has own guard, or copies parent)
        \Rector\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector::class,
        \Rector\TypeDeclaration\Rector\ClassMethod\KnownMagicClassMethodTypeRector::class,
        \Rector\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector::class,
        \Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationBasedOnParentClassMethodRector::class,
        \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromSymfonySerializerRector::class,
        \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromGetRepositoryDocblockRector::class,
        \Rector\TypeDeclaration\Rector\FunctionLike\AddParamTypeSplFixedArrayRector::class,
        // Group F: Not type-declaration changes
        'Rector\\TypeDeclaration\\Rector\\Empty_\\EmptyOnNullableObjectToInstanceOfRector', // Rector < 2.9
        \Rector\CodeQuality\Rector\Class_\ReturnIteratorInDataProviderRector::class,
        'Rector\\TypeDeclaration\\Rector\\BooleanAnd\\BinaryOpNullableToInstanceofRector', // Rector < 2.9
        'Rector\\TypeDeclaration\\Rector\\While_\\WhileNullableToInstanceofRector', // Rector < 2.9
    ];

    /**
     * @return array<class-string<\Rector\Contract\Rector\RectorInterface>, string>
     */
    public static function getRuleGuardMap(): array
    {
        // Rules that don't exist in every supported Rector version are written as
        // string literals instead of ::class, so static analysis against an older
        // Rector doesn't report them as unknown classes.
        /** @var array<class-string<\Rector\Contract\Rector\RectorInterface>, string> $map */
        $map = [
            \Rector\TypeDeclaration\Rector\Class_\ReturnTypeFromStrictTernaryRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector::class => BackwardCompatibleRector::GUARD_PROPERTY_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\AddParamFromDimFetchKeyUseRector::class => BackwardCompatibleRector::GUARD_PARAM_TYPE_ON_CLASS,
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ParamTypeByParentCallTypeRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE_ON_CLASS, // Rector < 2.9
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\AddParamStringTypeFromSprintfUseRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE, // Rector < 2.9
            \Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeFromPropertyTypeRector::class => BackwardCompatibleRector::GUARD_PARAM_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeFromTryCatchTypeRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\AddVoidReturnTypeWhereNoReturnRector' => BackwardCompatibleRector::GUARD_RETURN_TYPE, // Rector < 2.8
            'Rector\\TypeDeclaration\\Rector\\ClassLike\\AddVoidReturnTypeWhereNoReturnRector' => BackwardCompatibleRector::GUARD_RETURN_TYPE, // Rector >= 2.8
            \Rector\TypeDeclaration\Rector\ClassMethod\BoolReturnTypeFromBooleanConstReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\BoolReturnTypeFromBooleanStrictReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\BoolReturnTypeFromBooleanConstAndStrictReturnsRector' => BackwardCompatibleRector::GUARD_RETURN_TYPE, // Rector >= 2.7
            \Rector\TypeDeclaration\Rector\ClassMethod\NumericReturnTypeFromStrictReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\NumericReturnTypeFromStrictScalarReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ParamTypeByMethodCallTypeRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE, // Rector < 2.9
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ObjectParamTypeByMethodCallTypeRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE, // Rector < 2.9
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ScalarParamTypeByMethodCallTypeRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE, // Rector < 2.9
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ArrayParamTypeByMethodCallTypeRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE, // Rector < 2.9
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnNullableTypeRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromReturnCastRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromReturnDirectArrayRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromReturnNewRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictConstantReturnRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictFluentReturnRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictNativeCallRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictNewArrayRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictParamRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictTypedCallRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictTypedPropertyRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnNeverTypeRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\ReturnUnionTypeRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictScalarReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictStringReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
            \Rector\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector::class => BackwardCompatibleRector::GUARD_PARAM_TYPE,
            'Rector\\TypeDeclaration\\Rector\\ClassMethod\\StrictStringParamConcatRector' => BackwardCompatibleRector::GUARD_PARAM_TYPE, // Rector < 2.9
            \Rector\TypeDeclaration\Rector\FunctionLike\AddReturnTypeDeclarationFromYieldsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
        ];

        return $map;
    }

    /**
     * Raise your type coverage from the safest type rules
     * to more affecting ones, one level at a time
     *
     * Use this method in consumer projects instead of RectorConfig::configure()->withTypeCoverageLevel():
     *
     *   RectorConfig::configure()
     *     ->withRules(\Art4\RectorBcLibrary\Set::withTypeCoverageLevel(0))
     *   ;
     *
     * @return array<class-string<\Rector\Contract\Rector\RectorInterface>>
     */
    public static function withTypeCoverageLevel(int $level): array
    {
        if ($level < 0) {
            throw new \InvalidArgumentException(
                \sprintf('Expected a non-negative integer. Got: %s', $level)
            );
        }

        $levelRules = \Rector\Configuration\Levels\LevelRulesResolver::resolve($level, self::getTypeDeclarationRules(), __METHOD__);

        $levelRulesCount = \count($levelRules);
        $maxLevelGap = 10;

        if ($levelRulesCount + $maxLevelGap < $level) {
            throw new \DomainException(\sprintf(
                <<<'TEXT'
                    The "->withRules(\%1$s::%2$s())" level contains only %3$d rules, but you set level to %4$s. You are using the full set now!

                    Time to switch to the more efficient set:

                    ->withSets([
                        \%1$s::BC_TYPE_DECLARATION
                    ])
                    TEXT,
                __CLASS__,
                __FUNCTION__,
                $levelRulesCount,
                $level
            ));
        }

        return $levelRules;
    }
}
