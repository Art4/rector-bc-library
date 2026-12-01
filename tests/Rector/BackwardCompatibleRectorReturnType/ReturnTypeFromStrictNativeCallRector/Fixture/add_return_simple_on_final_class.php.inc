<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictNativeCallRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function run()
    {
        return strlen('value');
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictNativeCallRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function run(): int
    {
        return strlen('value');
    }
}