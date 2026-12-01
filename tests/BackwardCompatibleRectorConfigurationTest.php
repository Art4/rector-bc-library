<?php

declare(strict_types=1);

namespace Art4\RectorBcLibrary\Tests;

use Art4\RectorBcLibrary\Rector\BackwardCompatibleRector;
use InvalidArgumentException;
use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class BackwardCompatibleRectorConfigurationTest extends TestCase
{
    /**
     * @dataProvider provideInvalidConfigurationThrowsCases
     *
     * @param mixed[] $configuration
     */
    #[DataProvider('provideInvalidConfigurationThrowsCases')]
    public function testInvalidConfigurationThrows(array $configuration, string $expectedMessage): void
    {
        // Validation happens before the guards are touched, so no constructor is needed
        $rector = (new ReflectionClass(BackwardCompatibleRector::class))->newInstanceWithoutConstructor();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($expectedMessage);

        $rector->configure($configuration);
    }

    public static function provideInvalidConfigurationThrowsCases(): Iterator
    {
        yield 'unknown key' => [['treat_final_anotation_as_final' => true], 'Unknown configuration key'];
        yield 'value without key' => [[true], 'Unknown configuration key'];
        yield 'string instead of boolean' => [
            [BackwardCompatibleRector::TREAT_FINAL_ANNOTATION_AS_FINAL => 'true'],
            'must be a boolean',
        ];
        yield 'null instead of boolean' => [
            [BackwardCompatibleRector::TREAT_FINAL_ANNOTATION_AS_FINAL => null],
            'must be a boolean',
        ];
    }
}
