<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictReturnsRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function increaseNumber(int $number)
    {
        return ++$number;
    }

    public function decreaseNumber(int $number)
    {
        return --$number;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictReturnsRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function increaseNumber(int $number): int
    {
        return ++$number;
    }

    public function decreaseNumber(int $number)
    {
        return --$number;
    }
}