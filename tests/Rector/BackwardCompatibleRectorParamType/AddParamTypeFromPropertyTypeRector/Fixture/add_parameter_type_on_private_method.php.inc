<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\AddParamTypeFromPropertyTypeRector\Fixture\AddParameterTypeOnPrivateMethod;

class SomeClass
{
    private string $name;

    private function setName($name)
    {
        $this->name = $name;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\AddParamTypeFromPropertyTypeRector\Fixture\AddParameterTypeOnPrivateMethod;

class SomeClass
{
    private string $name;

    private function setName(string $name)
    {
        $this->name = $name;
    }
}