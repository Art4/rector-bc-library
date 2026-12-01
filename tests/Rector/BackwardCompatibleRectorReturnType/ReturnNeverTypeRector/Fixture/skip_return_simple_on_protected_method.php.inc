<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnNeverTypeRector\Fixture\SkipReturnSimpleOnProtectedMethod;

class SomeClass
{
    protected function run()
    {
        throw new InvalidException();
    }
}