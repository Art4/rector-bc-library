<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictScalarReturnsRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function foo(): mixed
    {
        if (true) {
            return 'yes';
        }

        return 'no';
    }
}