<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\Fixture\SkipPublicMethod;

class SomeClass
{
    private string $name;

    public function setName($name)
    {
        $this->name = $name;
    }
}
