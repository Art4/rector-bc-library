<?php

declare(strict_types=1);

use Art4\RectorBcLibrary\Rector\BackwardCompatibleRector;
use Rector\Config\RectorConfig;

BackwardCompatibleRector::clearRuleConfigurations();
BackwardCompatibleRector::clearContainer();

return static function (RectorConfig $rectorConfig): void {
    BackwardCompatibleRector::setContainer($rectorConfig);

    // String literal instead of ::class: the rule was removed in Rector 2.9
    $rule = 'Rector\\TypeDeclaration\\Rector\\ClassMethod\\ParamTypeByParentCallTypeRector';

    if (is_a($rule, \Rector\Contract\Rector\RectorInterface::class, true)) {
        BackwardCompatibleRector::addRuleConfiguration(
            $rule,
            BackwardCompatibleRector::GUARD_PARAM_TYPE_ON_CLASS
        );
        $rectorConfig->rule($rule);
        $rectorConfig->skip([$rule]);
    }

    $rectorConfig->rule(BackwardCompatibleRector::class);
};
