<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\AddReturnTypeDeclarationFromYieldsRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function provide()
    {
        yield 1;
    }
}