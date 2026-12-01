<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\StrictArrayParamDimFetchRector\Fixture\AddParameterTypeOnFinalMethod;

class SomeClass
{
    final public function resolve($item)
    {
        return $item['name'];
    }
}
-----
<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorParamType\StrictArrayParamDimFetchRector\Fixture\AddParameterTypeOnFinalMethod;

class SomeClass
{
    final public function resolve(array $item)
    {
        return $item['name'];
    }
}