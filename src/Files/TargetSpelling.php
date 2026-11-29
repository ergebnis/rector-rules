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

namespace Ergebnis\Rector\Rules\Files;

/**
 * @internal
 */
final class TargetSpelling
{
    private Spelling $spelling;
    private ?NamespacePrefix $namespacePrefix;

    private function __construct(
        Spelling $spelling,
        ?NamespacePrefix $namespacePrefix
    ) {
        $this->spelling = $spelling;
        $this->namespacePrefix = $namespacePrefix;
    }

    public static function relativeToNamespacePrefix(
        Spelling $spelling,
        NamespacePrefix $namespacePrefix
    ): self {
        return new self(
            $spelling,
            $namespacePrefix,
        );
    }

    public static function relativeToNamespaceOfFile(Spelling $spelling): self
    {
        return new self(
            $spelling,
            null,
        );
    }

    public function spelling(): Spelling
    {
        return $this->spelling;
    }

    public function isRelativeToNamespacePrefix(): bool
    {
        return $this->namespacePrefix instanceof NamespacePrefix;
    }
}
