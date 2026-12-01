<?php

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorTreatFinalAnnotation\Fixture\SkipClassWithoutFinalAnnotation;

class SomeClass
{
    protected $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function run()
    {
        echo 'run';
    }

    public function get($key)
    {
        $data = [
            'name' => 'John',
        ];

        return $data[$key];
    }
}
