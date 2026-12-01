<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictTernaryRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function getValue($number): mixed
    {
        return $number ? 100 : 500;
    }
}