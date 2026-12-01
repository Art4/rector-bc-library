<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\AddReturnMultipleOnFinalClass;

final class SomeClass
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    public function getStatus()
    {
        if ($this->active) {
            return self::STATUS_ACTIVE;
        }
        return self::STATUS_INACTIVE;
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\ReturnTypeFromStrictConstantReturnRector\Fixture\AddReturnMultipleOnFinalClass;

final class SomeClass
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    public function getStatus(): int
    {
        if ($this->active) {
            return self::STATUS_ACTIVE;
        }
        return self::STATUS_INACTIVE;
    }
}