<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictReturnsRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function increaseNumber(int $number): mixed
    {
        return ++$number;
    }
}