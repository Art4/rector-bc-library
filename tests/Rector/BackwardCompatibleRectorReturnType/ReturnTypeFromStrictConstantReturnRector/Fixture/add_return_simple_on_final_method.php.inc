<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    public const NAME = 'name';

    final public function getName()
    {
        return self::NAME;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    public const NAME = 'name';

    final public function getName(): string
    {
        return self::NAME;
    }
}