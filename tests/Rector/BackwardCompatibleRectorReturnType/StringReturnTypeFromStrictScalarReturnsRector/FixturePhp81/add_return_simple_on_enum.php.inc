<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictScalarReturnsRector\FixturePhp81;

enum SomeEnum
{
    case A;

    public function foo()
    {
        if (true) {
            return 'yes';
        }

        return 'no';
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictScalarReturnsRector\FixturePhp81;

enum SomeEnum
{
    case A;

    public function foo(): string
    {
        if (true) {
            return 'yes';
        }

        return 'no';
    }
}
