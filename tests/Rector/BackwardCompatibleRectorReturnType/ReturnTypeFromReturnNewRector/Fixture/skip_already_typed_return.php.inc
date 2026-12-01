<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromReturnNewRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function create(): mixed
    {
        return new \stdClass();
    }
}