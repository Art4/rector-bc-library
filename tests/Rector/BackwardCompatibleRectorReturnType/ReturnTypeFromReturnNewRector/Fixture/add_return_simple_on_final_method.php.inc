<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromReturnNewRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function create()
    {
        return new \stdClass();
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromReturnNewRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function create(): \stdClass
    {
        return new \stdClass();
    }
}