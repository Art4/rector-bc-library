<?php

declare(strict_types=1);

namespace Art4\RectorBcLibrary\Tests;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * PHPStan keeps the first reflection it sees for a class or function name,
 * across fixtures and test classes. A name declared by two fixtures makes
 * the result of a test depend on the order of the tests (#15).
 */
final class FixtureClassNamesTest extends TestCase
{
    public function testNoNameIsDeclaredByTwoFixtures(): void
    {
        $declaringFixtures = [];

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS)
        );

        /** @var SplFileInfo $file */
        foreach ($files as $file) {
            if ($file->getExtension() !== 'inc') {
                continue;
            }

            // The expected output after the separator repeats the names of the input
            $input = explode("\n-----\n", (string) file_get_contents($file->getPathname()))[0];

            preg_match('/^namespace\s+([^;{\s]+)/m', $input, $namespace);
            preg_match_all(
                '/^(?:(?:final|abstract|readonly)\s+)*(?:class|interface|trait|enum|function)\s+&?(\w+)/m',
                $input,
                $declarations
            );

            foreach ($declarations[1] as $name) {
                $fullName = strtolower(($namespace[1] ?? '') . '\\' . $name);
                $path = substr($file->getPathname(), \strlen(__DIR__) + 1);
                $declaringFixtures[$fullName][$path] = $path;
            }
        }

        self::assertNotEmpty($declaringFixtures);

        $shared = array_filter($declaringFixtures, static fn(array $paths): bool => \count($paths) > 1);

        self::assertSame([], $shared, 'Give each of these fixtures its own namespace');
    }
}
