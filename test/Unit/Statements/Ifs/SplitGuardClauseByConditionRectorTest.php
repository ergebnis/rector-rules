<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/rector-rules
 */

namespace Ergebnis\Rector\Rules\Test\Unit\Statements\Ifs;

use Rector\Testing;

/**
 * @covers \Ergebnis\Rector\Rules\Statements\Ifs\SplitGuardClauseByConditionRector
 */
final class SplitGuardClauseByConditionRectorTest extends Testing\PHPUnit\AbstractRectorTestCase
{
    /**
     * @dataProvider provideData
     */
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    /**
     * @return \Iterator<string, array{string}>
     */
    public static function provideData(): iterable
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/../../../Fixture/Statements/Ifs/SplitGuardClauseByConditionRector/');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/../../../Fixture/Statements/Ifs/SplitGuardClauseByConditionRector/config.php';
    }
}
