<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictParamRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function resolve(\stdClass $item)
    {
        return $item;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictParamRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function resolve(\stdClass $item): \stdClass
    {
        return $item;
    }
}