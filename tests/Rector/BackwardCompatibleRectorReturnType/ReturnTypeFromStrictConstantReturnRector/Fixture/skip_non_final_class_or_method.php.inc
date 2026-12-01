<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public const NAME = 'name';

    public function getName()
    {
        return self::NAME;
    }
}