<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictParamRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function resolve(\stdClass $item)
    {
        return $item;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictParamRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function resolve(\stdClass $item): \stdClass
    {
        return $item;
    }
}