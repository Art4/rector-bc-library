<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\AddVoidReturnTypeWhereNoReturnRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function getValues()
    {
        $value = 1000;
        return;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\AddVoidReturnTypeWhereNoReturnRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function getValues(): void
    {
        $value = 1000;
        return;
    }
}