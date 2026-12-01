<?php

declare(strict_types=1);

use Art4\RectorBcLibrary\Rector\BackwardCompatibleRector;
use Rector\Config\RectorConfig;
use Rector\Contract\Rector\RectorInterface;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamFromDimFetchKeyUseRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeFromPropertyTypeRector;
use Rector\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictScalarReturnsRector;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector;

BackwardCompatibleRector::clearRuleConfigurations();
BackwardCompatibleRector::clearContainer();

return static function (RectorConfig $rectorConfig): void {
    BackwardCompatibleRector::setContainer($rectorConfig);

    $originalRectors = [
        // The rule moved from ClassMethod to ClassLike in Rector 2.8, only one of them exists
        'Rector\\TypeDeclaration\\Rector\\ClassMethod\\AddVoidReturnTypeWhereNoReturnRector' => BackwardCompatibleRector::GUARD_RETURN_TYPE,
        'Rector\\TypeDeclaration\\Rector\\ClassLike\\AddVoidReturnTypeWhereNoReturnRector' => BackwardCompatibleRector::GUARD_RETURN_TYPE,
        StringReturnTypeFromStrictScalarReturnsRector::class => BackwardCompatibleRector::GUARD_RETURN_TYPE,
        AddParamTypeFromPropertyTypeRector::class => BackwardCompatibleRector::GUARD_PARAM_TYPE,
        AddParamFromDimFetchKeyUseRector::class => BackwardCompatibleRector::GUARD_PARAM_TYPE_ON_CLASS,
        TypedPropertyFromStrictConstructorRector::class => BackwardCompatibleRector::GUARD_PROPERTY_TYPE,
    ];

    foreach ($originalRectors as $originalRector => $guard) {
        if (! class_exists($originalRector) || ! is_a($originalRector, RectorInterface::class, true)) {
            continue;
        }

        BackwardCompatibleRector::addRuleConfiguration($originalRector, $guard);
        $rectorConfig->rule($originalRector);
        $rectorConfig->skip([$originalRector]);
    }

    $rectorConfig->ruleWithConfiguration(BackwardCompatibleRector::class, [
        BackwardCompatibleRector::TREAT_FINAL_ANNOTATION_AS_FINAL => true,
    ]);
};
