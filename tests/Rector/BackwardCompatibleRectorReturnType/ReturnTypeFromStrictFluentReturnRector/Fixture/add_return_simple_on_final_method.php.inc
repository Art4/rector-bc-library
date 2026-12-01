<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictFluentReturnRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function run()
    {
        return $this;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictFluentReturnRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function run(): static
    {
        return $this;
    }
}