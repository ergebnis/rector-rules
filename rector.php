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

use Ergebnis\Rector\Rules;
use Rector\Config;
use Rector\PHPUnit;
use Rector\ValueObject;

return static function (Config\RectorConfig $rectorConfig): void {
    $rectorConfig->cacheDirectory(__DIR__ . '/.build/rector/');

    $rectorConfig->paths([
        __DIR__ . '/bin/',
        __DIR__ . '/src/',
        __DIR__ . '/test/Unit/',
        __DIR__ . '/.php-cs-fixer.php',
        __DIR__ . '/composer-dependency-analyser.php',
        __DIR__ . '/rector.php',
    ]);

    $rectorConfig->phpVersion(ValueObject\PhpVersion::PHP_74);

    $rectorConfig->rules([
        Rules\Expressions\Arrays\SortAssociativeArrayByKeyRector::class,
        Rules\Expressions\Matches\SortMatchArmsByConditionalRector::class,
        Rules\Faker\GeneratorPropertyFetchToMethodCallRector::class,
    ]);

    $rectorConfig->ruleWithConfiguration(Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector::class, [
        'namespacePrefixes' => [
            'Ergebnis\Rector\Rules',
        ],
        'parentNamespacePrefixes' => [
            'Faker',
            'PhpParser',
            'PHPStan',
            'PHPUnit',
            'Rector',
            'Symplify',
        ],
    ]);

    $rectorConfig->sets([
        PHPUnit\Set\PHPUnitSetList::COMPOSER_BASED,
    ]);
};
