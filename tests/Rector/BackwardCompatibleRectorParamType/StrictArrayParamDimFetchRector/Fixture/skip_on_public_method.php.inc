<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\StrictArrayParamDimFetchRector\Fixture\SkipOnPublicMethod;

class SomeClass
{
    public function resolve($item)
    {
        return $item['name'];
    }
}