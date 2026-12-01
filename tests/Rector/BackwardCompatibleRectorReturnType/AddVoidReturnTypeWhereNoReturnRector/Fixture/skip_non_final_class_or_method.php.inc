<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\AddVoidReturnTypeWhereNoReturnRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function getValues()
    {
        $value = 1000;
        return;
    }
}