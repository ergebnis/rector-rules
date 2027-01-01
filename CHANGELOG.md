# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

For a full diff see [`1.26.1...main`][1.26.1...main].

## [`1.26.1`][1.26.1]

For a full diff see [`1.26.0...1.26.1`][1.26.0...1.26.1].

### Fixed

- Adjusted `Rules\Statements\Ifs\SplitGuardClauseByConditionRector` to keep the line breaks around a condition that spans multiple lines ([#560]), by [@localheinz]
- Adjusted `Rules\Statements\Ifs\SplitGuardClauseByConditionRector` to no longer create invalid code from guard clauses in `if` statements with alternative syntax ([#561]), by [@localheinz]

## [`1.26.0`][1.26.0]

For a full diff see [`1.25.0...1.26.0`][1.25.0...1.26.0].

### Changed

- Allowed installation of `nikic/php-parser:^4.19.5` ([#559]), by [@localheinz]

## [`1.25.0`][1.25.0]

For a full diff see [`1.24.0...1.25.0`][1.24.0...1.25.0].

### Added

- Added `Rules\Statements\Ifs\SplitGuardClauseByConditionRector` ([#558]), by [@localheinz]

## [`1.24.0`][1.24.0]

For a full diff see [`1.23.0...1.24.0`][1.23.0...1.24.0].

### Changed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to read files with fewer traversals of the syntax tree ([#549]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to cache imports by symbol kind ([#551]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to leave global constants in DocBlock types alone ([#548]), by [@localheinz]

## [`1.23.0`][1.23.0]

For a full diff see [`1.22.4...1.23.0`][1.22.4...1.23.0].

### Changed

- Required `rector/rector:^2.9.5` ([#544]), by [@localheinz]
- Required `phpstan/phpstan:^2.4.0` ([#545]), by [@localheinz]
- Required `nikic/php-parser:^5.10.0` ([#547]), by [@localheinz]

## [`1.22.4`][1.22.4]

For a full diff see [`1.22.3...1.22.4`][1.22.3...1.22.4].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to respell references to symbols in the namespace of the file when forcing relative references ([#540]), by [@localheinz]

## [`1.22.3`][1.22.3]

For a full diff see [`1.22.2...1.22.3`][1.22.2...1.22.3].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to remove imports of parent namespaces that are no longer referenced ([#520]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to respell references to a class named like the namespace of the file ([#521]), by [@localheinz]

## [`1.22.2`][1.22.2]

For a full diff see [`1.22.1...1.22.2`][1.22.1...1.22.2].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to respell names in attributes that PHP 7.4 parses as comments ([#508]), by [@localheinz]

## [`1.22.1`][1.22.1]

For a full diff see [`1.22.0...1.22.1`][1.22.0...1.22.1].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to keep the scope of rules that run after it when it respells names ([#507]), by [@localheinz]

## [`1.22.0`][1.22.0]

For a full diff see [`1.21.0...1.22.0`][1.21.0...1.22.0].

### Changed

- Allowed installation on PHP 8.7 ([#506]), by [@localheinz]

## [`1.21.0`][1.21.0]

For a full diff see [`1.20.0...1.21.0`][1.20.0...1.21.0].

### Changed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to discover namespace prefixes from names in DocBlocks that are relative to an import ([#489]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to process files faster by reading them again only after a namespace prefix changed them ([#503]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to replace an import of a parent namespace whose alias matches the last segment of a namespace prefix, such as `use Smarty;` for `Smarty\Smarty` ([#488]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to handle items of group imports, which it ignored when looking for collisions and existing imports, such as `use Symfony\Component\{Console, Mailer};`, and to keep the function and constant items of a group import it changes ([#492]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to skip a namespace prefix whose last segment collides with the alias of an import or the name of a declared class, interface, trait, or enum in a different case ([#493]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to keep the comments of a group import it replaces with an import of a namespace prefix ([#494]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to reference symbols relative to the namespace of a file in a child namespace of a namespace prefix when the file declares a class, interface, trait, or enum, or imports a name, like the last segment of the namespace prefix ([#497]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to reference unqualified names in DocBlocks relative to the namespace prefix when the `forceRelativeReferences` option is enabled, also when the code does not reference them, while leaving PHPDoc keywords, template names, and type aliases alone ([#499]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to keep the fully qualified names of the names it rewrites, so that rules running after it resolve them correctly ([#500]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to reference class names in constant references in DocBlocks, such as `@var Stmt\Use_::TYPE_*`, relative to the namespace prefix, instead of skipping the file ([#502]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to separate an import it adds from the next statement with a blank line ([#505]), by [@localheinz]

## [`1.20.0`][1.20.0]

For a full diff see [`1.19.0...1.20.0`][1.19.0...1.20.0].

### Added

- Added support for PHP 8.6 ([#468]), by [@localheinz]
- Added `Rules\Files\RemoveAvoidableImportAliasRector` ([#482]), by [@localheinz]

### Changed

- Adjusted `Rules\Files\RemoveAvoidableImportAliasRector` to remove aliases from imports of functions and constants ([#298]), by [@localheinz]
- Required `rector/rector:^2.8.4` ([#470]), by [@localheinz]
- Adjusted `Rules\Expressions\Matches\SortMatchArmsByConditionalRector` to sort match arms with negative integer conditionals ([#474]), by [@localheinz]
- Adjusted `Rules\Expressions\CallLikes\RemoveNamedArgumentForSingleParameterRector` to remove named arguments for attributes whose constructor has a single parameter ([#481]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to reference qualified function calls and constant fetches relative to configured namespace prefixes ([#484]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to discover namespace prefixes from the namespaces of qualified function calls and constant fetches ([#486]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to skip a namespace prefix that is imported with an alias ([#458]), by [@localheinz]
- Adjusted `Rules\PHPUnit\ReplaceTestAttributeWithTestPrefixRector` to skip a method when its prefixed name is already declared, and to update `#[Depends]`, `#[DependsUsingDeepClone]`, and `#[DependsUsingShallowClone]` attributes that reference a renamed method ([#471]), by [@localheinz]
- Adjusted `Rules\Expressions\Matches\SortMatchArmsByConditionalRector` to skip a match with duplicate conditionals, since sorting could change which arm matches ([#476]), by [@localheinz]
- Adjusted `Rules\Expressions\Matches\SortMatchArmsByConditionalRector` to compare resolved class names when detecting duplicate conditionals and to skip a match with `self::class`, `static::class`, or `parent::class` conditionals ([#477]), by [@localheinz]
- Adjusted `Rules\Expressions\Arrays\SortAssociativeArrayByKeyRector` to skip an array with duplicate keys, comparing resolved class names, and an array with `self::class`, `static::class`, or `parent::class` keys, since sorting could change which value a key holds ([#478]), by [@localheinz]
- Adjusted `Rules\PHPUnit\ReplaceTestAttributeWithTestPrefixRector` to remove `#[Test]` attributes from methods whose names already start with `test` ([#479]), by [@localheinz]
- Adjusted `Rules\Faker\GeneratorPropertyFetchToMethodCallRector` to replace null-safe property fetches ([#480]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to skip a namespace prefix whose last segment is a reserved name, such as `Symfony\Component\String` ([#485]), by [@localheinz]

## [`1.19.0`][1.19.0]

For a full diff see [`1.18.5...1.19.0`][1.18.5...1.19.0].

### Changed

- Required `rector/rector:^2.8.2` ([#453]), by [@localheinz]

## [`1.18.5`][1.18.5]

For a full diff see [`1.18.4...1.18.5`][1.18.4...1.18.5].

### Changed

- Allowed installation on PHP 8.6 ([#412]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to skip a namespace prefix when a rewritten reference or an added import would collide with an existing import or a partially qualified reference ([#414]), by [@localheinz]

## [`1.18.4`][1.18.4]

For a full diff see [`1.18.3...1.18.4`][1.18.3...1.18.4].

### Changed

- Required `rector/rector:^2.6.7` ([#408]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to reference namespaced symbols relative to the namespace of the file when the file is declared in a child namespace of a namespace prefix and the symbols are declared in the namespace of the file or one of its child namespaces ([#410]), by [@localheinz]

## [`1.18.3`][1.18.3]

For a full diff see [`1.18.2...1.18.3`][1.18.2...1.18.3].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to reference namespaced symbols in doc blocks consistently with code ([#361]), by [@localheinz]

## [`1.18.2`][1.18.2]

For a full diff see [`1.18.1...1.18.2`][1.18.1...1.18.2].

### Fixed

- Adjusted `Rules\Expressions\Arrays\SortAssociativeArrayByKeyRector` and `Rules\Expressions\Matches\SortMatchArmsByConditionalRector` to return `null` when they do not modify a node to avoid cache invalidation ([#355]), by [@localheinz]

## [`1.18.1`][1.18.1]

For a full diff see [`1.18.0...1.18.1`][1.18.0...1.18.1].

### Fixed

- Adjusted `Rules\Expressions\CallLikes\RemoveNamedArgumentForSingleParameterRector` to ignore first-class callables ([#339]), by [@localheinz]

## [`1.18.0`][1.18.0]

For a full diff see [`1.17.0...1.18.0`][1.17.0...1.18.0].

### Added

- Added `Rules\Expressions\CallLikes\RemoveNamedArgumentForSingleParameterRector` ([#337]), by [@localheinz]

## [`1.17.0`][1.17.0]

For a full diff see [`1.16.0...1.17.0`][1.16.0...1.17.0].

### Added

- Added `Rules\PHPUnit\ReplaceTestAttributeWithTestPrefixRector` ([#336]), by [@localheinz]

## [`1.16.0`][1.16.0]

For a full diff see [`1.15.2...1.16.0`][1.15.2...1.16.0].

### Added

- Added `Rules\Expressions\Matches\SortMatchArmsByConditionalRector` ([#333]), by [@localheinz]

### Deprecated

- Deprecated `Arrays\SortAssociativeArrayByKeyRector` in favor of `Expressions\Arrays\SortAssociativeArrayByKeyRector` ([#335]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to skip fully-qualified function calls and constant references ([#334]), by [@localheinz]

## [`1.15.2`][1.15.2]

For a full diff see [`1.15.1...1.15.2`][1.15.1...1.15.2].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to rewrite references relative to current namespace when file has only prefix import ([#327]), by [@localheinz]

## [`1.15.1`][1.15.1]

For a full diff see [`1.15.0...1.15.1`][1.15.0...1.15.1].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to rewrite partially-qualified names when `forceRelativeReferences` is enabled ([#326]), by [@localheinz]

## [`1.15.0`][1.15.0]

For a full diff see [`1.14.1...1.15.0`][1.14.1...1.15.0].

### Added

- Added `discoverNamespacePrefixes` configuration option to `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to automatically discover parent namespace prefixes from file references ([#324]), by [@localheinz]

## [`1.14.1`][1.14.1]

For a full diff see [`1.14.0...1.14.1`][1.14.0...1.14.1].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to remove imports in file where namespace is identical to namespace prefix ([#316]), by [@localheinz]

## [`1.14.0`][1.14.0]

For a full diff see [`1.13.2...1.14.0`][1.13.2...1.14.0].

### Added

- Added `forceRelativeReferences` configuration option to `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to force references to be expressed relative to the namespace prefix even when the file namespace matches the prefix ([#315]), by [@localheinz]

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` and `Rules\Files\UseImportRelativeToNamespacePrefixRector` to reject arrays that are not lists ([#314]), by [@localheinz]

## [`1.13.2`][1.13.2]

For a full diff see [`1.13.1...1.13.2`][1.13.1...1.13.2].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to remove unnecessary imports without adding a prefix import when the file namespace is the parent namespace prefix ([#312]), by [@localheinz]

## [`1.13.1`][1.13.1]

For a full diff see [`1.13.0...1.13.1`][1.13.0...1.13.1].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to remove unnecessary imports without adding a prefix import when the file namespace matches the namespace prefix ([#312]), by [@localheinz]

## [`1.13.0`][1.13.0]

For a full diff see [`1.12.5...1.13.0`][1.12.5...1.13.0].

### Added

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to allow configuring parent namespace prefixes for automatic discovery of namespace prefixes ([#310]), by [@localheinz]

## [`1.12.5`][1.12.5]

For a full diff see [`1.12.4...1.12.5`][1.12.4...1.12.5].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to also rewrite fully-qualified references to namespaced symbols identical to a namespace prefix ([#303]), by [@localheinz]
- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to handle grouped use statements ([#306]), by [@localheinz]

## [`1.12.4`][1.12.4]

For a full diff see [`1.12.3...1.12.4`][1.12.3...1.12.4].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to handle fully qualified references ([#302]), by [@localheinz]

## [`1.12.3`][1.12.3]

For a full diff see [`1.12.2...1.12.3`][1.12.2...1.12.3].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to skip rewriting when the namespace prefix alias collides with a class, interface, trait, or enum declared in the same file ([#301]), by [@localheinz]

## [`1.12.2`][1.12.2]

For a full diff see [`1.12.1...1.12.2`][1.12.1...1.12.2].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to support parent namespace imports ([#300]), by [@localheinz]

## [`1.12.1`][1.12.1]

For a full diff see [`1.12.0...1.12.1`][1.12.0...1.12.1].

### Fixed

- Adjusted `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to support overlapping namespace prefixes by deferring to the more specific prefix ([#298]), by [@localheinz]

## [`1.12.0`][1.12.0]

For a full diff see [`1.11.1...1.12.0`][1.11.1...1.12.0].

### Added

- Added `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` to replace references to namespaced symbols (classes, functions, constants) whose fully-qualified name starts with a namespace prefix so they are relative to that prefix ([#295]), by [@localheinz]

### Fixed

- Adjusted `Rules\Arrays\SortAssociativeArrayByKeyRector` and `Rules\Files\UseImportRelativeToNamespacePrefixRector` to reject unknown configuration keys ([#297]), by [@localheinz]

### Deprecated

- Deprecated `Rules\Files\UseImportRelativeToNamespacePrefixRector` in favor of `Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector` ([#296]), by [@localheinz]

## [`1.11.1`][1.11.1]

For a full diff see [`1.11.0...1.11.1`][1.11.0...1.11.1].

### Fixed

- Adjusted `Rules\Files\UseImportRelativeToNamespacePrefixRector` to adjust DocBlocks as well ([#294]), by [@localheinz]

## [`1.11.0`][1.11.0]

For a full diff see [`1.10.0...1.11.0`][1.10.0...1.11.0].

### Added

- Added `Rules\Files\UseImportRelativeToNamespacePrefixRector` to allow replacing sub-namespace imports with parent namespace imports and updating references to use relative names ([#291]), by [@localheinz]

## [`1.10.0`][1.10.0]

For a full diff see [`1.9.0...1.10.0`][1.9.0...1.10.0].

### Added

- Added support for PHP 8.5 ([#281]), by [@localheinz]

### Fixed

- Required `rector/rector:^2.3.8` ([#290]), by [@localheinz]

## [`1.9.0`][1.9.0]

For a full diff see [`1.8.0...1.9.0`][1.8.0...1.9.0].

### Changed

- Adjusted `Rules\Arrays\SortAssociativeArrayByKeyRector` to resolve values for keys referring to `::class` pseudo constants from the original name instead of the fully-qualified class name ([#265]), by [@localheinz]

## [`1.8.0`][1.8.0]

For a full diff see [`1.7.0...1.8.0`][1.7.0...1.8.0].

### Changed

- Adjusted `Rules\Arrays\SortAssociativeArrayByKeyRector` to resolve values for keys referring to `::class` pseudo constants ([#258]), by [@localheinz]

## [`1.7.0`][1.7.0]

For a full diff see [`1.6.0...1.7.0`][1.6.0...1.7.0].

### Added

- Added `Rules\Faker\GeneratorPropertyFetchToMethodCallRector` to allow replacing references to deprecated properties of `Faker\Generator` with method calls ([#249]), by [@localheinz]

### Changed

- Required `rector/rector:^2.1.3` ([#248]), by [@localheinz]

## [`1.6.0`][1.6.0]

For a full diff see [`1.5.1...1.6.0`][1.5.1...1.6.0].

### Changed

- Allowed installation on PHP 8.5 ([#225]), by [@localheinz]

## [`1.5.1`][1.5.1]

For a full diff see [`1.5.0...1.5.1`][1.5.0...1.5.1].

### Fixed

- Removed an unnecessary condition in `Rules\Arrays\SortAssociativeArrayByKeyRector` ([#210]), by [@localheinz]
- Reverted back to using `strcmp` as default comparison function in `Rules\Arrays\SortAssociativeArrayByKeyRector` ([#216]), by [@localheinz]

## [`1.5.0`][1.5.0]

For a full diff see [`1.4.0...1.5.0`][1.4.0...1.5.0].

### Changed

- Allowed configuring `Rules\Arrays\SortAssociativeArrayByKeyRector` ([#210]), by [@localheinz]

## [`1.4.0`][1.4.0]

For a full diff see [`1.3.0...1.4.0`][1.3.0...1.4.0].

### Changed

- Required `rector/rector:^2.0.11` ([#199]), by [@localheinz]
- Adjusted `Rules\Arrays\SortAssociativeArrayByKeyRector` to stop ignoring associative arrays used in sub-classes of `PHPUnit\Framework\TestCase` ([#200]), by [@localheinz]

## [`1.3.0`][1.3.0]

For a full diff see [`1.2.0...1.3.0`][1.2.0...1.3.0].

### Added

- Added support for `rector/rector:^2.0.0` ([#171]), by [@localheinz]

## [`1.2.0`][1.2.0]

For a full diff see [`1.1.0...1.2.0`][1.1.0...1.2.0].

### Added

- Added support for PHP 8.4 ([#162]), by [@localheinz]

### Changed

- Required `rector/rector:^1.0.0` ([#161]), by [@localheinz]

## [`1.1.0`][1.1.0]

For a full diff see [`1.0.1...1.1.0`][1.0.1...1.1.0].

### Changed

- Allowed installation on PHP 8.4 ([#139]), by [@localheinz]

## [`1.0.1`][1.0.1]

For a full diff see [`1.0.0...1.0.1`][1.0.0...1.0.1].

### Fixed

- Allowed installation of `rector/rector:~0.19.2` ([#77]), by [@localheinz]

## [`1.0.0`][1.0.0]

For a full diff see [`0.4.0...1.0.0`][0.4.0...1.0.0].

### Changed

- Required `rector/rector:^1.0.0` ([#76]), by [@localheinz]

## [`0.4.0`][0.4.0]

For a full diff see [`0.3.0...0.4.0`][0.3.0...0.4.0].

### Changed

- Required `rector/rector:~0.19.2` ([#64]), by [@localheinz]
- Allowed installation of `nikic/php-parser:^5.0.0` ([#65]), by [@localheinz]

## [`0.3.0`][0.3.0]

For a full diff see [`0.2.0...0.3.0`][0.2.0...0.3.0].

### Added

- Added support for PHP 8.0 ([#36]), by [@localheinz]
- Added support for PHP 7.4 ([#37]), by [@localheinz]

## [`0.2.0`][0.2.0]

For a full diff see [`0.1.0...0.2.0`][0.1.0...0.2.0].

### Added

- Added support for PHP 8.3 ([#34]), by [@localheinz]

### Changed

- Updated `rector/rector ([#3]), by [@localheinz]

## [`0.1.0`][0.1.0]

For a full diff see [`fd198f0...0.1.0`][fd198f0...0.1.0].

### Added

- Added `Rules\Arrays\SortAssociativeArrayByKeyRector` ([#1]), by [@localheinz]

[0.1.0]: https://github.com/ergebnis/rector-rules/releases/tag/0.1.0
[0.2.0]: https://github.com/ergebnis/rector-rules/releases/tag/0.2.0
[0.3.0]: https://github.com/ergebnis/rector-rules/releases/tag/0.3.0
[0.4.0]: https://github.com/ergebnis/rector-rules/releases/tag/0.4.0
[1.0.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.0.0
[1.0.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.0.1
[1.1.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.1.0
[1.2.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.2.0
[1.3.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.3.0
[1.4.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.4.0
[1.5.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.5.0
[1.5.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.5.1
[1.6.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.6.0
[1.7.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.7.0
[1.8.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.8.0
[1.9.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.9.0
[1.10.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.10.0
[1.11.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.11.0
[1.11.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.11.1
[1.12.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.12.0
[1.12.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.12.1
[1.12.2]: https://github.com/ergebnis/rector-rules/releases/tag/1.12.2
[1.12.3]: https://github.com/ergebnis/rector-rules/releases/tag/1.12.3
[1.12.4]: https://github.com/ergebnis/rector-rules/releases/tag/1.12.4
[1.12.5]: https://github.com/ergebnis/rector-rules/releases/tag/1.12.5
[1.13.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.13.0
[1.13.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.13.1
[1.13.2]: https://github.com/ergebnis/rector-rules/releases/tag/1.13.2
[1.14.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.14.0
[1.14.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.14.1
[1.15.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.15.0
[1.15.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.15.1
[1.15.2]: https://github.com/ergebnis/rector-rules/releases/tag/1.15.2
[1.16.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.16.0
[1.17.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.17.0

[fd198f0...0.1.0]: https://github.com/ergebnis/rector-rules/compare/fd198f0...0.1.0
[0.1.0...0.2.0]: https://github.com/ergebnis/rector-rules/compare/0.1.0...0.2.0
[0.2.0...0.3.0]: https://github.com/ergebnis/rector-rules/compare/0.2.0...0.3.0
[0.3.0...0.4.0]: https://github.com/ergebnis/rector-rules/compare/0.3.0...0.4.0
[0.4.0...1.0.0]: https://github.com/ergebnis/rector-rules/compare/0.4.0...1.0.0
[1.0.0...1.0.1]: https://github.com/ergebnis/rector-rules/compare/1.0.0...1.0.1
[1.0.1...1.1.0]: https://github.com/ergebnis/rector-rules/compare/1.0.1...1.1.0
[1.1.0...1.2.0]: https://github.com/ergebnis/rector-rules/compare/1.1.0...1.2.0
[1.2.0...1.3.0]: https://github.com/ergebnis/rector-rules/compare/1.2.0...1.3.0
[1.3.0...1.4.0]: https://github.com/ergebnis/rector-rules/compare/1.3.0...1.4.0
[1.4.0...1.5.0]: https://github.com/ergebnis/rector-rules/compare/1.4.0...1.5.0
[1.5.0...1.5.1]: https://github.com/ergebnis/rector-rules/compare/1.5.0...1.5.1
[1.5.1...1.6.0]: https://github.com/ergebnis/rector-rules/compare/1.5.1...1.6.0
[1.6.0...1.7.0]: https://github.com/ergebnis/rector-rules/compare/1.6.0...1.7.0
[1.7.0...1.8.0]: https://github.com/ergebnis/rector-rules/compare/1.7.0...1.8.0
[1.8.0...1.9.0]: https://github.com/ergebnis/rector-rules/compare/1.8.0...1.9.0
[1.9.0...1.10.0]: https://github.com/ergebnis/rector-rules/compare/1.9.0...1.10.0
[1.10.0...1.11.0]: https://github.com/ergebnis/rector-rules/compare/1.10.0...1.11.0
[1.11.0...1.11.1]: https://github.com/ergebnis/rector-rules/compare/1.11.0...1.11.1
[1.11.1...1.12.0]: https://github.com/ergebnis/rector-rules/compare/1.11.1...1.12.0
[1.12.0...1.12.1]: https://github.com/ergebnis/rector-rules/compare/1.12.0...1.12.1
[1.12.1...1.12.2]: https://github.com/ergebnis/rector-rules/compare/1.12.1...1.12.2
[1.12.2...1.12.3]: https://github.com/ergebnis/rector-rules/compare/1.12.2...1.12.3
[1.12.3...1.12.4]: https://github.com/ergebnis/rector-rules/compare/1.12.3...1.12.4
[1.12.4...1.12.5]: https://github.com/ergebnis/rector-rules/compare/1.12.4...1.12.5
[1.12.5...1.13.0]: https://github.com/ergebnis/rector-rules/compare/1.12.5...1.13.0
[1.13.0...1.13.1]: https://github.com/ergebnis/rector-rules/compare/1.13.0...1.13.1
[1.13.1...1.13.2]: https://github.com/ergebnis/rector-rules/compare/1.13.1...1.13.2
[1.13.2...1.14.0]: https://github.com/ergebnis/rector-rules/compare/1.13.2...1.14.0
[1.14.0...1.14.1]: https://github.com/ergebnis/rector-rules/compare/1.14.0...1.14.1
[1.14.1...1.15.0]: https://github.com/ergebnis/rector-rules/compare/1.14.1...1.15.0
[1.15.0...1.15.1]: https://github.com/ergebnis/rector-rules/compare/1.15.0...1.15.1
[1.15.1...1.15.2]: https://github.com/ergebnis/rector-rules/compare/1.15.1...1.15.2
[1.15.2...1.16.0]: https://github.com/ergebnis/rector-rules/compare/1.15.2...1.16.0
[1.16.0...1.17.0]: https://github.com/ergebnis/rector-rules/compare/1.16.0...1.17.0
[1.17.0...1.18.0]: https://github.com/ergebnis/rector-rules/compare/1.17.0...1.18.0
[1.18.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.18.0
[1.18.0...1.18.1]: https://github.com/ergebnis/rector-rules/compare/1.18.0...1.18.1
[1.18.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.18.1
[1.18.1...1.18.2]: https://github.com/ergebnis/rector-rules/compare/1.18.1...1.18.2
[1.18.2]: https://github.com/ergebnis/rector-rules/releases/tag/1.18.2
[1.18.2...1.18.3]: https://github.com/ergebnis/rector-rules/compare/1.18.2...1.18.3
[1.18.3]: https://github.com/ergebnis/rector-rules/releases/tag/1.18.3
[1.18.3...1.18.4]: https://github.com/ergebnis/rector-rules/compare/1.18.3...1.18.4
[1.18.4]: https://github.com/ergebnis/rector-rules/releases/tag/1.18.4
[1.18.4...1.18.5]: https://github.com/ergebnis/rector-rules/compare/1.18.4...1.18.5
[1.18.5]: https://github.com/ergebnis/rector-rules/releases/tag/1.18.5
[1.18.5...1.19.0]: https://github.com/ergebnis/rector-rules/compare/1.18.5...1.19.0
[1.19.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.19.0
[1.19.0...1.20.0]: https://github.com/ergebnis/rector-rules/compare/1.19.0...1.20.0
[1.20.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.20.0
[1.20.0...1.21.0]: https://github.com/ergebnis/rector-rules/compare/1.20.0...1.21.0
[1.21.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.21.0
[1.21.0...1.22.0]: https://github.com/ergebnis/rector-rules/compare/1.21.0...1.22.0
[1.22.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.22.0
[1.22.0...1.22.1]: https://github.com/ergebnis/rector-rules/compare/1.22.0...1.22.1
[1.22.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.22.1
[1.22.1...1.22.2]: https://github.com/ergebnis/rector-rules/compare/1.22.1...1.22.2
[1.22.2]: https://github.com/ergebnis/rector-rules/releases/tag/1.22.2
[1.22.2...1.22.3]: https://github.com/ergebnis/rector-rules/compare/1.22.2...1.22.3
[1.22.3]: https://github.com/ergebnis/rector-rules/releases/tag/1.22.3
[1.22.3...1.22.4]: https://github.com/ergebnis/rector-rules/compare/1.22.3...1.22.4
[1.22.4]: https://github.com/ergebnis/rector-rules/releases/tag/1.22.4
[1.22.4...1.23.0]: https://github.com/ergebnis/rector-rules/compare/1.22.4...1.23.0
[1.23.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.23.0
[1.23.0...1.24.0]: https://github.com/ergebnis/rector-rules/compare/1.23.0...1.24.0
[1.24.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.24.0
[1.24.0...1.25.0]: https://github.com/ergebnis/rector-rules/compare/1.24.0...1.25.0
[1.25.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.25.0
[1.25.0...1.26.0]: https://github.com/ergebnis/rector-rules/compare/1.25.0...1.26.0
[1.26.0]: https://github.com/ergebnis/rector-rules/releases/tag/1.26.0
[1.26.0...1.26.1]: https://github.com/ergebnis/rector-rules/compare/1.26.0...1.26.1
[1.26.1]: https://github.com/ergebnis/rector-rules/releases/tag/1.26.1
[1.26.1...main]: https://github.com/ergebnis/rector-rules/compare/1.26.1...main

[#1]: https://github.com/ergebnis/rector-rules/pull/1
[#3]: https://github.com/ergebnis/rector-rules/pull/3
[#34]: https://github.com/ergebnis/rector-rules/pull/34
[#36]: https://github.com/ergebnis/rector-rules/pull/36
[#37]: https://github.com/ergebnis/rector-rules/pull/37
[#64]: https://github.com/ergebnis/rector-rules/pull/64
[#65]: https://github.com/ergebnis/rector-rules/pull/65
[#76]: https://github.com/ergebnis/rector-rules/pull/76
[#77]: https://github.com/ergebnis/rector-rules/pull/77
[#139]: https://github.com/ergebnis/rector-rules/pull/139
[#161]: https://github.com/ergebnis/rector-rules/pull/161
[#162]: https://github.com/ergebnis/rector-rules/pull/162
[#171]: https://github.com/ergebnis/rector-rules/pull/171
[#199]: https://github.com/ergebnis/rector-rules/pull/199
[#200]: https://github.com/ergebnis/rector-rules/pull/200
[#210]: https://github.com/ergebnis/rector-rules/pull/210
[#216]: https://github.com/ergebnis/rector-rules/pull/216
[#225]: https://github.com/ergebnis/rector-rules/pull/225
[#248]: https://github.com/ergebnis/rector-rules/pull/248
[#249]: https://github.com/ergebnis/rector-rules/pull/249
[#258]: https://github.com/ergebnis/rector-rules/pull/258
[#265]: https://github.com/ergebnis/rector-rules/pull/265
[#281]: https://github.com/ergebnis/rector-rules/pull/281
[#290]: https://github.com/ergebnis/rector-rules/pull/290
[#291]: https://github.com/ergebnis/rector-rules/pull/291
[#294]: https://github.com/ergebnis/rector-rules/pull/294
[#295]: https://github.com/ergebnis/rector-rules/pull/295
[#296]: https://github.com/ergebnis/rector-rules/pull/296
[#297]: https://github.com/ergebnis/rector-rules/pull/297
[#298]: https://github.com/ergebnis/rector-rules/pull/298
[#300]: https://github.com/ergebnis/rector-rules/pull/300
[#301]: https://github.com/ergebnis/rector-rules/pull/301
[#302]: https://github.com/ergebnis/rector-rules/pull/302
[#303]: https://github.com/ergebnis/rector-rules/pull/303
[#306]: https://github.com/ergebnis/rector-rules/pull/306
[#310]: https://github.com/ergebnis/rector-rules/pull/310
[#312]: https://github.com/ergebnis/rector-rules/pull/312
[#314]: https://github.com/ergebnis/rector-rules/pull/314
[#315]: https://github.com/ergebnis/rector-rules/pull/315
[#316]: https://github.com/ergebnis/rector-rules/pull/316
[#324]: https://github.com/ergebnis/rector-rules/pull/324
[#326]: https://github.com/ergebnis/rector-rules/pull/326
[#327]: https://github.com/ergebnis/rector-rules/pull/327
[#333]: https://github.com/ergebnis/rector-rules/pull/333
[#334]: https://github.com/ergebnis/rector-rules/pull/334
[#335]: https://github.com/ergebnis/rector-rules/pull/335
[#336]: https://github.com/ergebnis/rector-rules/pull/336
[#337]: https://github.com/ergebnis/rector-rules/pull/337
[#339]: https://github.com/ergebnis/rector-rules/pull/339
[#355]: https://github.com/ergebnis/rector-rules/pull/355
[#361]: https://github.com/ergebnis/rector-rules/pull/361
[#408]: https://github.com/ergebnis/rector-rules/pull/408
[#410]: https://github.com/ergebnis/rector-rules/pull/410
[#412]: https://github.com/ergebnis/rector-rules/pull/412
[#414]: https://github.com/ergebnis/rector-rules/pull/414
[#453]: https://github.com/ergebnis/rector-rules/pull/453
[#458]: https://github.com/ergebnis/rector-rules/pull/458
[#468]: https://github.com/ergebnis/rector-rules/pull/468
[#470]: https://github.com/ergebnis/rector-rules/pull/470
[#471]: https://github.com/ergebnis/rector-rules/pull/471
[#474]: https://github.com/ergebnis/rector-rules/pull/474
[#476]: https://github.com/ergebnis/rector-rules/pull/476
[#477]: https://github.com/ergebnis/rector-rules/pull/477
[#478]: https://github.com/ergebnis/rector-rules/pull/478
[#479]: https://github.com/ergebnis/rector-rules/pull/479
[#480]: https://github.com/ergebnis/rector-rules/pull/480
[#481]: https://github.com/ergebnis/rector-rules/pull/481
[#482]: https://github.com/ergebnis/rector-rules/pull/482
[#484]: https://github.com/ergebnis/rector-rules/pull/484
[#485]: https://github.com/ergebnis/rector-rules/pull/485
[#486]: https://github.com/ergebnis/rector-rules/pull/486
[#488]: https://github.com/ergebnis/rector-rules/pull/488
[#489]: https://github.com/ergebnis/rector-rules/pull/489
[#492]: https://github.com/ergebnis/rector-rules/pull/492
[#493]: https://github.com/ergebnis/rector-rules/pull/493
[#494]: https://github.com/ergebnis/rector-rules/pull/494
[#497]: https://github.com/ergebnis/rector-rules/pull/497
[#499]: https://github.com/ergebnis/rector-rules/pull/499
[#500]: https://github.com/ergebnis/rector-rules/pull/500
[#502]: https://github.com/ergebnis/rector-rules/pull/502
[#503]: https://github.com/ergebnis/rector-rules/pull/503
[#505]: https://github.com/ergebnis/rector-rules/pull/505
[#506]: https://github.com/ergebnis/rector-rules/pull/506
[#507]: https://github.com/ergebnis/rector-rules/pull/507
[#508]: https://github.com/ergebnis/rector-rules/pull/508
[#520]: https://github.com/ergebnis/rector-rules/pull/520
[#521]: https://github.com/ergebnis/rector-rules/pull/521
[#540]: https://github.com/ergebnis/rector-rules/pull/540
[#544]: https://github.com/ergebnis/rector-rules/pull/544
[#545]: https://github.com/ergebnis/rector-rules/pull/545
[#547]: https://github.com/ergebnis/rector-rules/pull/547
[#548]: https://github.com/ergebnis/rector-rules/pull/548
[#549]: https://github.com/ergebnis/rector-rules/pull/549
[#551]: https://github.com/ergebnis/rector-rules/pull/551
[#558]: https://github.com/ergebnis/rector-rules/pull/558
[#559]: https://github.com/ergebnis/rector-rules/pull/559
[#560]: https://github.com/ergebnis/rector-rules/pull/560
[#561]: https://github.com/ergebnis/rector-rules/pull/561

[@localheinz]: https://github.com/localheinz
