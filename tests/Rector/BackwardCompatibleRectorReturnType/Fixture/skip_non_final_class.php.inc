<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\Fixture\SkipNonFinalClass;

class SomeClass
{
    public function getValues()
    {
        $value = 1000;
        return;
    }
}
