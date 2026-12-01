<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictStringReturnsRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function foo($value): mixed
    {
        if ($value) {
            return 'yes';
        }

        return strtoupper($value);
    }
}