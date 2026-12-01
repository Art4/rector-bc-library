<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictTernaryRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function getValue($number)
    {
        return $number ? 100 : 500;
    }
}