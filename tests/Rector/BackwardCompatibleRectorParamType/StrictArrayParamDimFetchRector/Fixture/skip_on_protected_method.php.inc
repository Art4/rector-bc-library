<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\StrictArrayParamDimFetchRector\Fixture\SkipOnProtectedMethod;

class SomeClass
{
    protected function resolve($item)
    {
        return $item['name'];
    }
}