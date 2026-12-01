<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictScalarReturnsRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function foo()
    {
        if (true) {
            return 'yes';
        }

        return 'no';
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictScalarReturnsRector\Fixture\AddReturnSimpleOnFinalMethod;

class SomeClass
{
    final public function foo(): string
    {
        if (true) {
            return 'yes';
        }

        return 'no';
    }
}