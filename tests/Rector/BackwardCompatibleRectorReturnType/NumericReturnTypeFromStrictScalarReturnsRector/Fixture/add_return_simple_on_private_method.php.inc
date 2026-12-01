<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictScalarReturnsRector\Fixture\AddReturnSimpleOnPrivateMethod;

class SomeClass
{
    private function getNumber()
    {
        return 200;
    }

    public function getAnotherNumber()
    {
        return 300;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictScalarReturnsRector\Fixture\AddReturnSimpleOnPrivateMethod;

class SomeClass
{
    private function getNumber(): int
    {
        return 200;
    }

    public function getAnotherNumber()
    {
        return 300;
    }
}