<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\ScalarParamTypeByMethodCallTypeRector\Fixture\AddParameterTypeOnFinalMethod;

class SomeTypedService
{
    public function run(int $number): void
    {}
}

class UseDependency
{
    public function __construct(
        private SomeTypedService $someTypedService
    ) {
    }

    final public function go($value)
    {
        $this->someTypedService->run($value);
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\ScalarParamTypeByMethodCallTypeRector\Fixture\AddParameterTypeOnFinalMethod;

class SomeTypedService
{
    public function run(int $number): void
    {}
}

class UseDependency
{
    public function __construct(
        private SomeTypedService $someTypedService
    ) {
    }

    final public function go(int $value)
    {
        $this->someTypedService->run($value);
    }
}