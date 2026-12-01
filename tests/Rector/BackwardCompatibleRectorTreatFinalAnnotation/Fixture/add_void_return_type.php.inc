<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\AddVoidReturnType;

/**
 * @final
 */
class SomeClass
{
    public function run()
    {
        echo 'run';
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\AddVoidReturnType;

/**
 * @final
 */
class SomeClass
{
    public function run(): void
    {
        echo 'run';
    }
}
