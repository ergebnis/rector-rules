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

namespace Ergebnis\Rector\Rules\Test\Unit\Files;

use Ergebnis\Rector\Rules;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\Rector\Rules\Files\TargetSpelling
 *
 * @uses \Ergebnis\Rector\Rules\Files\NamespacePrefix
 * @uses \Ergebnis\Rector\Rules\Files\NamespaceSegment
 * @uses \Ergebnis\Rector\Rules\Files\NamespaceSegments
 * @uses \Ergebnis\Rector\Rules\Files\Spelling
 */
final class TargetSpellingTest extends Framework\TestCase
{
    public function testRelativeToNamespaceOfFileReturnsTargetSpelling(): void
    {
        $spelling = Rules\Files\Spelling::fromString('Bar\Baz');

        $targetSpelling = Rules\Files\TargetSpelling::relativeToNamespaceOfFile($spelling);

        self::assertSame($spelling, $targetSpelling->spelling());
        self::assertFalse($targetSpelling->isRelativeToNamespacePrefix());
    }

    public function testRelativeToNamespacePrefixReturnsTargetSpelling(): void
    {
        $spelling = Rules\Files\Spelling::fromString('Foo\Bar\Baz');

        $targetSpelling = Rules\Files\TargetSpelling::relativeToNamespacePrefix(
            $spelling,
            Rules\Files\NamespacePrefix::fromString('Example\Foo'),
        );

        self::assertSame($spelling, $targetSpelling->spelling());
        self::assertTrue($targetSpelling->isRelativeToNamespacePrefix());
    }
}
