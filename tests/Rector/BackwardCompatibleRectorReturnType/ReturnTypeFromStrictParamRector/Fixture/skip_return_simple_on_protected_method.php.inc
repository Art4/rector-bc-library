<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictParamRector\Fixture\SkipReturnSimpleOnProtectedMethod;

class SomeClass
{
    protected function resolve(\stdClass $item)
    {
        return $item;
    }
}