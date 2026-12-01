<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnUnionTypeRector\Fixture\SkipReturnSimpleOnProtectedMethod;

class SomeClass
{
    protected function getData()
    {
        if (rand(0, 1)) {
            return null;
        }

        if (rand(0, 1)) {
            return new \DateTime('now');
        }

        return new \stdClass;
    }
}