<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\AddReturnSimpleOnPrivateMethod;

class SomeClass
{
    public const NAME = 'name';

    private function getName()
    {
        return self::NAME;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\AddReturnSimpleOnPrivateMethod;

class SomeClass
{
    public const NAME = 'name';

    private function getName(): string
    {
        return self::NAME;
    }
}