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
final class NamespacePrefixPlanner
{
    private const RESERVED_NAMES = [
        'array',
        'bool',
        'callable',
        'false',
        'float',
        'int',
        'iterable',
        'mixed',
        'never',
        'null',
        'object',
        'parent',
        'self',
        'static',
        'string',
        'true',
        'void',
    ];
    private NameResolver $nameResolver;

    public function __construct(NameResolver $nameResolver)
    {
        $this->nameResolver = $nameResolver;
    }

    public function plan(
        File $file,
        NamespacePrefix $namespacePrefix,
        NamespacePrefixes $moreSpecificNamespacePrefixes,
        bool $forceRelativeReferences
    ): ?NamespacePrefixPlan {
        $namespacePrefixPlan = $this->planIgnoring(
            $file,
            $namespacePrefix,
            $moreSpecificNamespacePrefixes,
            $forceRelativeReferences,
            SymbolReferences::create(),
        );

        if ($namespacePrefixPlan instanceof NamespacePrefixPlan) {
            return $namespacePrefixPlan;
        }

        if ($forceRelativeReferences) {
            return null;
        }

        $symbolReferencesToClassNamedLikeNamespace = self::symbolReferencesToClassNamedLikeNamespace(
            $file,
            $namespacePrefix,
        );

        if ([] === $symbolReferencesToClassNamedLikeNamespace->toArray()) {
            return null;
        }

        return $this->planIgnoring(
            $file,
            $namespacePrefix,
            $moreSpecificNamespacePrefixes,
            $forceRelativeReferences,
            $symbolReferencesToClassNamedLikeNamespace,
        );
    }

    private function planIgnoring(
        File $file,
        NamespacePrefix $namespacePrefix,
        NamespacePrefixes $moreSpecificNamespacePrefixes,
        bool $forceRelativeReferences,
        SymbolReferences $ignoredSymbolReferences
    ): ?NamespacePrefixPlan {
        $lastNamespaceSegment = $namespacePrefix->lastNamespaceSegment()->toString();

        if (\in_array(\strtolower($lastNamespaceSegment), self::RESERVED_NAMES, true)) {
            return null;
        }

        $classImports = $file->imports()->ofSymbolKind(SymbolKind::classLike())->toArray();

        $hasNamespacePrefixImport = false;
        $hasNamespacePrefixImportWithAlias = false;

        foreach ($classImports as $import) {
            if (!$import->fullyQualifiedName()->is($namespacePrefix)) {
                continue;
            }

            if ($import->hasLocalName(LocalName::fromString($lastNamespaceSegment))) {
                $hasNamespacePrefixImport = true;
            } else {
                $hasNamespacePrefixImportWithAlias = true;
            }
        }

        if (
            $hasNamespacePrefixImportWithAlias
            && !$hasNamespacePrefixImport
        ) {
            return null;
        }

        $isDeclaredInNamespacePrefix = static function (Import $import) use ($namespacePrefix, $moreSpecificNamespacePrefixes): bool {
            return !$import->fullyQualifiedName()->is($namespacePrefix)
                && $import->fullyQualifiedName()->isDeclaredIn($namespacePrefix)
                && !$import->fullyQualifiedName()->isOrIsDeclaredInOneOf($moreSpecificNamespacePrefixes);
        };

        $isMatchingImport = static function (Import $import) use ($file, $isDeclaredInNamespacePrefix): bool {
            return $isDeclaredInNamespacePrefix($import)
                && self::isReferenced($file, $import);
        };

        $matchingImports = \array_filter(
            $classImports,
            $isMatchingImport,
        );

        $unusedImports = \array_filter($classImports, static function (Import $import) use ($file, $isDeclaredInNamespacePrefix): bool {
            return $isDeclaredInNamespacePrefix($import)
                && !self::isReferenced($file, $import);
        });

        $hasMatchingImports = [] !== $matchingImports;

        if (!self::isRelevant(
            $file,
            $namespacePrefix,
            $moreSpecificNamespacePrefixes,
            $classImports,
            $hasMatchingImports,
            $hasNamespacePrefixImport,
            $forceRelativeReferences,
        )) {
            return null;
        }

        $namespace = $file->namespace();

        $namespaceIsOrContainsNamespacePrefix = false;
        $namespaceIsInsideNamespacePrefix = false;

        if (!$forceRelativeReferences) {
            $namespaceIsOrContainsNamespacePrefix = $namespace->isOrContains($namespacePrefix);
            $namespaceIsInsideNamespacePrefix = $namespace->isInside($namespacePrefix);
        }

        $unavailableFirstNamespaceSegments = [
            \strtolower($lastNamespaceSegment),
        ];

        foreach ($classImports as $import) {
            if ($isMatchingImport($import)) {
                continue;
            }

            $unavailableFirstNamespaceSegments[] = \strtolower($import->localName()->toString());
        }

        $requiresNamespacePrefixImport = false;
        $respellingsSoFar = [];

        foreach ($file->symbolReferences()->toArray() as $symbolReference) {
            if ($symbolReference->location()->isDocBlockText()) {
                continue;
            }

            if (\in_array($symbolReference, $ignoredSymbolReferences->toArray(), true)) {
                continue;
            }

            $targetSpelling = self::targetSpelling(
                $symbolReference,
                $file,
                $namespacePrefix,
                $moreSpecificNamespacePrefixes,
                $namespaceIsOrContainsNamespacePrefix,
                $namespaceIsInsideNamespacePrefix,
                $unavailableFirstNamespaceSegments,
            );

            if (!$targetSpelling instanceof TargetSpelling) {
                continue;
            }

            if ($targetSpelling->isRelativeToNamespacePrefix()) {
                $requiresNamespacePrefixImport = true;
            }

            if (self::isSpelledAs($symbolReference, $targetSpelling->spelling())) {
                continue;
            }

            $respellingsSoFar[] = Respelling::create(
                $symbolReference,
                $targetSpelling->spelling(),
            );
        }

        $respellings = Respellings::create(...$respellingsSoFar);

        if (
            !$namespaceIsInsideNamespacePrefix
            && !$requiresNamespacePrefixImport
        ) {
            $requiresNamespacePrefixImport = !$namespaceIsOrContainsNamespacePrefix;
        }

        if (
            !$hasMatchingImports
            && $respellings->isEmpty()
        ) {
            return null;
        }

        $replacedImport = null;

        if (
            $requiresNamespacePrefixImport
            && !$hasNamespacePrefixImport
        ) {
            if ($file->declaredClassLikeNames()->contains(ClassLikeName::fromString($lastNamespaceSegment))) {
                return null;
            }

            foreach ($classImports as $import) {
                if (
                    $import->fullyQualifiedName()->is($namespacePrefix)
                    || $import->fullyQualifiedName()->isDeclaredIn($namespacePrefix)
                ) {
                    continue;
                }

                if (!$import->hasLocalName(LocalName::fromString($lastNamespaceSegment))) {
                    continue;
                }

                if (!NamespacePrefix::fromString($import->fullyQualifiedName()->toString())->isNamespacePrefixOf($namespacePrefix)) {
                    return null;
                }

                $replacedImport = $import;
            }
        }

        $removedImports = [];

        if ($replacedImport instanceof Import) {
            $removedImports[] = $replacedImport;
        }

        foreach ($classImports as $import) {
            if ($import === $replacedImport) {
                continue;
            }

            if (!NamespacePrefix::fromString($import->fullyQualifiedName()->toString())->isNamespacePrefixOf($namespacePrefix)) {
                continue;
            }

            if (!self::isNoLongerReferenced($file, $respellings, $import)) {
                continue;
            }

            $removedImports[] = $import;
        }

        $importsAfterwards = [];

        foreach ($classImports as $import) {
            if (\in_array($import, $removedImports, true)) {
                continue;
            }

            if ($isMatchingImport($import)) {
                continue;
            }

            if (
                $import->fullyQualifiedName()->is($namespacePrefix)
                && !$requiresNamespacePrefixImport
            ) {
                continue;
            }

            $importsAfterwards[] = $import;
        }

        if (
            $requiresNamespacePrefixImport
            && !$hasNamespacePrefixImport
        ) {
            $importsAfterwards[] = Import::create(
                SymbolKind::classLike(),
                FullyQualifiedName::fromString($namespacePrefix->toString()),
                LocalName::fromString($lastNamespaceSegment),
            );
        }

        foreach ($file->imports()->toArray() as $import) {
            if (!\in_array($import, $classImports, true)) {
                $importsAfterwards[] = $import;
            }
        }

        if (!$this->resolvesToSameNames(
            $file,
            $respellings,
            Imports::create(...$importsAfterwards),
        )) {
            return null;
        }

        return NamespacePrefixPlan::create(
            $respellings,
            $hasNamespacePrefixImport,
            $requiresNamespacePrefixImport,
            Imports::create(...$removedImports),
            Imports::create(...\array_values($unusedImports)),
        );
    }

    private static function symbolReferencesToClassNamedLikeNamespace(
        File $file,
        NamespacePrefix $namespacePrefix
    ): SymbolReferences {
        $namespace = $file->namespace();

        return SymbolReferences::create(...\array_filter($file->symbolReferences()->toArray(), static function (SymbolReference $symbolReference) use ($namespace, $namespacePrefix): bool {
            $fullyQualifiedName = $symbolReference->fullyQualifiedName();

            if (!$fullyQualifiedName instanceof FullyQualifiedName) {
                return false;
            }

            return $symbolReference->symbolKind()->isClassLike()
                && $fullyQualifiedName->is($namespacePrefix)
                && $namespace->is($fullyQualifiedName);
        }));
    }

    private static function isReferenced(
        File $file,
        Import $import
    ): bool {
        foreach ($file->symbolReferences()->toArray() as $symbolReference) {
            if (self::isSpelledRelativeToImport($symbolReference, $symbolReference->spelling(), $import)) {
                return true;
            }
        }

        return false;
    }

    private static function isNoLongerReferenced(
        File $file,
        Respellings $respellings,
        Import $import
    ): bool {
        $isReferenced = false;

        foreach ($file->symbolReferences()->toArray() as $symbolReference) {
            if (!self::isSpelledRelativeToImport($symbolReference, $symbolReference->spelling(), $import)) {
                continue;
            }

            $isReferenced = true;

            $spelling = $respellings->spellingOf($symbolReference);

            if (!$spelling instanceof Spelling) {
                return false;
            }

            if (self::isSpelledRelativeToImport($symbolReference, $spelling, $import)) {
                return false;
            }
        }

        return $isReferenced;
    }

    private static function isSpelledRelativeToImport(
        SymbolReference $symbolReference,
        Spelling $spelling,
        Import $import
    ): bool {
        if ($spelling->isFullyQualified()) {
            return false;
        }

        if (
            $symbolReference->location()->isCode()
            && !$symbolReference->symbolKind()->isClassLike()
            && $spelling->isUnqualified()
        ) {
            return false;
        }

        return $import->hasLocalName(LocalName::fromString($spelling->leadingSegment()));
    }

    /**
     * @param list<Import> $classImports
     */
    private static function isRelevant(
        File $file,
        NamespacePrefix $namespacePrefix,
        NamespacePrefixes $moreSpecificNamespacePrefixes,
        array $classImports,
        bool $hasMatchingImports,
        bool $hasNamespacePrefixImport,
        bool $forceRelativeReferences
    ): bool {
        if (
            $hasMatchingImports
            || $hasNamespacePrefixImport
        ) {
            return true;
        }

        foreach ($classImports as $import) {
            if (NamespacePrefix::fromString($import->fullyQualifiedName()->toString())->isNamespacePrefixOf($namespacePrefix)) {
                return true;
            }
        }

        $namespace = $file->namespace();

        foreach ($file->symbolReferences()->toArray() as $symbolReference) {
            $spelling = $symbolReference->spelling();

            if ($symbolReference->location()->isCode()) {
                $fullyQualifiedName = $symbolReference->fullyQualifiedName();

                if (!$fullyQualifiedName instanceof FullyQualifiedName) {
                    continue;
                }

                if (
                    !$fullyQualifiedName->isOrIsDeclaredIn($namespacePrefix)
                    || $fullyQualifiedName->isOrIsDeclaredInOneOf($moreSpecificNamespacePrefixes)
                ) {
                    continue;
                }

                if ($spelling->isFullyQualified()) {
                    return true;
                }

                if ($forceRelativeReferences) {
                    return true;
                }

                continue;
            }

            if (\strpos($spelling->toString(), '\\' . $namespacePrefix->toString() . '\\') === 0) {
                return true;
            }

            if (
                !$forceRelativeReferences
                || $namespace->isGlobal()
                || $spelling->isFullyQualified()
                || $spelling->isUnqualified()
                || 1 !== \preg_match('/^[A-Z]/', $spelling->toString())
            ) {
                continue;
            }

            $fullyQualifiedName = $namespace->qualify($spelling);

            if (
                $fullyQualifiedName->isOrIsDeclaredIn($namespacePrefix)
                && !$fullyQualifiedName->isOrIsDeclaredInOneOf($moreSpecificNamespacePrefixes)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<string> $unavailableFirstNamespaceSegments
     */
    private static function targetSpelling(
        SymbolReference $symbolReference,
        File $file,
        NamespacePrefix $namespacePrefix,
        NamespacePrefixes $moreSpecificNamespacePrefixes,
        bool $namespaceIsOrContainsNamespacePrefix,
        bool $namespaceIsInsideNamespacePrefix,
        array $unavailableFirstNamespaceSegments
    ): ?TargetSpelling {
        $fullyQualifiedName = $symbolReference->fullyQualifiedName();

        if (!$fullyQualifiedName instanceof FullyQualifiedName) {
            return null;
        }

        if (
            !$fullyQualifiedName->is($namespacePrefix)
            && !$fullyQualifiedName->isDeclaredIn($namespacePrefix)
        ) {
            return null;
        }

        $spelling = $symbolReference->spelling();
        $isFullyQualified = $spelling->isFullyQualified();
        $isFunctionOrConstant = !$symbolReference->symbolKind()->isClassLike();

        if ($symbolReference->location()->isCode()) {
            if (
                $isFunctionOrConstant
                && $spelling->isUnqualified()
            ) {
                return null;
            }

            if (
                $isFunctionOrConstant
                && $fullyQualifiedName->is($namespacePrefix)
            ) {
                return null;
            }
        } elseif (!$isFullyQualified) {
            $import = $file->imports()
                ->ofSymbolKind(SymbolKind::classLike())
                ->forLocalName(LocalName::fromString($spelling->leadingSegment()));

            if (
                !$import instanceof Import
                && $file->namespace()->isGlobal()
            ) {
                return null;
            }
        }

        if ($fullyQualifiedName->isOrIsDeclaredInOneOf($moreSpecificNamespacePrefixes)) {
            return null;
        }

        $namespace = $file->namespace();

        if ($namespaceIsOrContainsNamespacePrefix) {
            if ($namespace->is($fullyQualifiedName)) {
                if ($isFunctionOrConstant) {
                    return null;
                }

                return TargetSpelling::relativeToNamespacePrefix(
                    self::spellingOfLastNamespaceSegment($namespacePrefix),
                    $namespacePrefix,
                );
            }

            $newSpelling = $namespace->relativeName($fullyQualifiedName);

            if (
                $symbolReference->location()->isCode()
                && $isFunctionOrConstant
                && $newSpelling->isUnqualified()
            ) {
                return null;
            }

            return TargetSpelling::relativeToNamespaceOfFile($newSpelling);
        }

        return self::nameRelativeToNamespacePrefixOrNamespaceOfContainingFile(
            $fullyQualifiedName,
            $namespacePrefix,
            $namespace,
            $namespaceIsInsideNamespacePrefix,
            $unavailableFirstNamespaceSegments,
            $symbolReference->location()->isCode() && $isFunctionOrConstant,
        );
    }

    private static function isSpelledAs(
        SymbolReference $symbolReference,
        Spelling $spelling
    ): bool {
        if ($symbolReference->location()->isCode()) {
            return $symbolReference->spelling()->withoutLeadingBackslash() === $spelling->toString();
        }

        return $symbolReference->spelling()->equals($spelling);
    }

    /**
     * @param list<string> $unavailableFirstNamespaceSegments
     */
    private static function nameRelativeToNamespacePrefixOrNamespaceOfContainingFile(
        FullyQualifiedName $fullyQualifiedName,
        NamespacePrefix $namespacePrefix,
        FileNamespace $namespace,
        bool $namespaceIsInsideNamespacePrefix,
        array $unavailableFirstNamespaceSegments,
        bool $requiresQualifiedName
    ): TargetSpelling {
        if (
            $namespaceIsInsideNamespacePrefix
            && $namespace->contains($fullyQualifiedName)
        ) {
            $name = $namespace->relativeName($fullyQualifiedName);

            $namespaceSegments = \explode(
                '\\',
                $name->toString(),
            );

            if (
                !\in_array(\strtolower($namespaceSegments[0]), $unavailableFirstNamespaceSegments, true)
                && (
                    !$requiresQualifiedName
                    || \count($namespaceSegments) > 1
                )
            ) {
                return TargetSpelling::relativeToNamespaceOfFile($name);
            }
        }

        if ($fullyQualifiedName->is($namespacePrefix)) {
            return TargetSpelling::relativeToNamespacePrefix(
                self::spellingOfLastNamespaceSegment($namespacePrefix),
                $namespacePrefix,
            );
        }

        return TargetSpelling::relativeToNamespacePrefix(
            Spelling::fromString(\sprintf(
                '%s\\%s',
                self::spellingOfLastNamespaceSegment($namespacePrefix)->toString(),
                $fullyQualifiedName->relativeTo($namespacePrefix)->toString(),
            )),
            $namespacePrefix,
        );
    }

    private static function spellingOfLastNamespaceSegment(NamespacePrefix $namespacePrefix): Spelling
    {
        return Spelling::fromString($namespacePrefix->lastNamespaceSegment()->toString());
    }

    private function resolvesToSameNames(
        File $file,
        Respellings $respellings,
        Imports $importsAfterwards
    ): bool {
        foreach ($file->symbolReferences()->toArray() as $symbolReference) {
            $fullyQualifiedName = $symbolReference->fullyQualifiedName();

            if (!$fullyQualifiedName instanceof FullyQualifiedName) {
                continue;
            }

            $spelling = $respellings->spellingOf($symbolReference);

            if (!$spelling instanceof Spelling) {
                $spelling = $symbolReference->spelling();
            }

            $fullyQualifiedNameAfterwards = $this->nameResolver->resolve(
                $spelling,
                $symbolReference->symbolKind(),
                $file->namespace(),
                $importsAfterwards,
            );

            if (!$fullyQualifiedNameAfterwards instanceof FullyQualifiedName) {
                return false;
            }

            if ($fullyQualifiedNameAfterwards->toString() !== $fullyQualifiedName->toString()) {
                return false;
            }
        }

        return true;
    }
}
