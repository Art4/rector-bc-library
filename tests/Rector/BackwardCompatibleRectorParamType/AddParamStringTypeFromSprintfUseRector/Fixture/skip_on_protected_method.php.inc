<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\AddParamStringTypeFromSprintfUseRector\Fixture\SkipOnProtectedMethod;

class SomeClass
{
    protected function formatMessage($name)
    {
        return sprintf('My name is %s', $name);
    }
}