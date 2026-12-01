<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictNewArrayRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function run(): mixed
    {
        $values = [];

        return $values;
    }
}