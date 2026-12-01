<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\AddParamTypeFromPropertyTypeRector\Fixture\SkipOnProtectedMethod;

class SomeClass
{
    private string $name;

    protected function setName($name)
    {
        $this->name = $name;
    }
}