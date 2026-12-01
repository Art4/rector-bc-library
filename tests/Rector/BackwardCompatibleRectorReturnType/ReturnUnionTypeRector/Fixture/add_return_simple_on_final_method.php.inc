<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnUnionTypeRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function getData()
    {
        if (rand(0, 1)) {
            return new \DateTime('now');
        }

        return new \stdClass;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnUnionTypeRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function getData(): \DateTime|\stdClass
    {
        if (rand(0, 1)) {
            return new \DateTime('now');
        }

        return new \stdClass;
    }
}