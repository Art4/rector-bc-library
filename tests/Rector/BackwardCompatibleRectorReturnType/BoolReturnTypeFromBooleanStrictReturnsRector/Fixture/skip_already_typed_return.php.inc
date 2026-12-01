<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\BoolReturnTypeFromBooleanStrictReturnsRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function isGreater($first, $second): mixed
    {
        return $first > $second;
    }
}