<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public const MESSAGE = 'hello';

    public function getMessage(): mixed
    {
        return self::MESSAGE;
    }
}