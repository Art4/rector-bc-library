<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\Fixture\SkipFinalDocblockClass;

/**
 * @final
 */
class SomeClass
{
    public function getValues()
    {
        $value = 1000;
        return;
    }
}
