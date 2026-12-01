<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\AddParamType;

/**
 * @final
 */
class SomeClass
{
    private string $name;

    public function setName($name): void
    {
        $this->name = $name;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\AddParamType;

/**
 * @final
 */
class SomeClass
{
    private string $name;

    public function setName(string $name): void
    {
        $this->name = $name;
    }
}
