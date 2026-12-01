<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\BoolReturnTypeFromBooleanConstReturnsRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function isActive()
    {
        return true;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\BoolReturnTypeFromBooleanConstReturnsRector\Fixture\AddReturnSimpleOnFinalClass;

final class SomeClass
{
    public function isActive(): bool
    {
        return true;
    }
}