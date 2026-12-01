<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamTypeOnClass\ParamTypeByParentCallTypeRector\Fixture\SkipNonFinalClass;

class ParentClass
{
    public function __construct(string $name)
    {
    }
}

class ChildClass extends ParentClass
{
    public function __construct($name)
    {
        parent::__construct($name);
    }
}