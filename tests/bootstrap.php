<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

// Load Rector's bundled php-parser before anything else autoloads the PhpParser classes of the
// project. Rector does this itself from PHPUnit 12 on, below that only when its first test starts.
// A test that builds nodes earlier, or the code coverage parsing the source files, then ends in the
// fatal error "Cannot declare class PhpParser\Node\UseItem" (#11), depending on the test order.
require_once __DIR__ . '/../vendor/rector/rector/preload.php';
