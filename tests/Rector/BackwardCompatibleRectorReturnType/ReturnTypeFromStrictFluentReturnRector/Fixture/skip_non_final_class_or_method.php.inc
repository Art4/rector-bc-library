<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictFluentReturnRector\Fixture\SkipNonFinalClassOrMethod;

class SomeClass
{
    public function run()
    {
        return $this;
    }
}