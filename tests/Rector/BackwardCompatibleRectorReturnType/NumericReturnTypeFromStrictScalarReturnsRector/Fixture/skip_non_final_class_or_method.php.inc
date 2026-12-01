<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\NumericReturnTypeFromStrictScalarReturnsRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function getNumber()
    {
        return 200;
    }
}