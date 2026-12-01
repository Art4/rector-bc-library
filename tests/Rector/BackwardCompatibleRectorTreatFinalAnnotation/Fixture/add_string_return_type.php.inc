<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\AddStringReturnType;

/**
 * @final
 */
class SomeClass
{
    public function name()
    {
        return 'name';
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\AddStringReturnType;

/**
 * @final
 */
class SomeClass
{
    public function name(): string
    {
        return 'name';
    }
}
