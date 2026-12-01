<?php

declare(strict_types=1);

namespace Art4\RectorBcLibrary\Tests\Rector\BackwardCompatibleRectorReturnType\StringReturnTypeFromStrictScalarReturnsRector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

final class StringReturnTypeFromStrictScalarReturnsRectorTest extends AbstractRectorTestCase
{
    /** @dataProvider provideCases */
    #[DataProvider('provideCases')]
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    /**
     * Separate from the data provider: PHP below 8.1 cannot parse an enum.
     */
    public function testEnum(): void
    {
        // no requirement attribute: PHPUnit 9 has none, and PHPUnit 12 ignores the annotation
        if (\PHP_VERSION_ID < 80100) {
            self::markTestSkipped('Enums require PHP 8.1');
        }

        $this->doTestFile(__DIR__ . '/FixturePhp81/add_return_simple_on_enum.php.inc');
    }

    public static function provideCases(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/Fixture');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/configured_rule.php';
    }
}
