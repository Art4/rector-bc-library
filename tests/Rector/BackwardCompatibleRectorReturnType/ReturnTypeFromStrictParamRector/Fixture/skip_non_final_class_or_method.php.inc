<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictParamRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function resolve(\stdClass $item)
    {
        return $item;
    }
}