<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\ParamTypeByMethodCallTypeRector\Fixture\SkipOnProtectedMethod;

interface SomeTypedService
{
    public function run(string $name);
}

class UseDependency
{
    public function __construct(
        private SomeTypedService $someTypedService
    ) {
    }

    protected function go($value)
    {
        $this->someTypedService->run($value);
    }
}