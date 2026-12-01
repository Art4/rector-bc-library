<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\AddVoidReturnTypeWhereNoReturnRector\Fixture\SkipAlreadyTypedReturn;

final class SomeClass
{
    public function getValues(): void
    {
        $value = 1000;
        return;
    }
}