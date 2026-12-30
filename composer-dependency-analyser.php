<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/rector-rules
 */

use ShipMonk\ComposerDependencyAnalyser\Config;

$configuration = new Config\Configuration();

return $configuration
    // The rule refers to a class from this package, but does not require it.
    ->ignoreErrorsOnPackage(
        'fakerphp/faker',
        [
            Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    );
