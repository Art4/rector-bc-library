<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictReturnsRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function increaseNumber(int $number)
    {
        return ++$number;
    }
}