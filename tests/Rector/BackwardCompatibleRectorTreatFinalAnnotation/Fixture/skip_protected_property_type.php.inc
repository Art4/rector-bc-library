<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\SkipProtectedPropertyType;

// Rector itself types a protected property only in a class with the "final" keyword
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
