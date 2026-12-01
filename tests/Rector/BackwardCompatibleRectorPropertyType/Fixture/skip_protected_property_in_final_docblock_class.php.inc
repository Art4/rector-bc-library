<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorPropertyType\Fixture\SkipProtectedPropertyInFinalDocblockClass;

/**
 * @final
 */
class SomeClass
{
    protected $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}
