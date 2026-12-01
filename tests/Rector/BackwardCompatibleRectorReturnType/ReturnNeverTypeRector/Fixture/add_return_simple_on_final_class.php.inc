<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnNeverTypeRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function run()
    {
        throw new InvalidException();
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnNeverTypeRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function run(): never
    {
        throw new InvalidException();
    }
}