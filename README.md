# rector-rules

[![Integrate](https://github.com/ergebnis/rector-rules/actions/workflows/integrate.yaml/badge.svg?branch=main)](https://github.com/ergebnis/rector-rules/actions/workflows/integrate.yaml)
[![Merge](https://github.com/ergebnis/rector-rules/actions/workflows/merge.yaml/badge.svg)](https://github.com/ergebnis/rector-rules/actions/workflows/merge.yaml)
[![Release](https://github.com/ergebnis/rector-rules/actions/workflows/release.yaml/badge.svg)](https://github.com/ergebnis/rector-rules/actions/workflows/release.yaml)

[![Code Coverage](https://codecov.io/gh/ergebnis/rector-rules/branch/main/graph/badge.svg)](https://codecov.io/gh/ergebnis/rector-rules)

[![Latest Stable Version](https://poser.pugx.org/ergebnis/rector-rules/v/stable)](https://packagist.org/packages/ergebnis/rector-rules)
[![Total Downloads](https://poser.pugx.org/ergebnis/rector-rules/downloads)](https://packagist.org/packages/ergebnis/rector-rules)
[![Monthly Downloads](https://poser.pugx.org/ergebnis/rector-rules/d/monthly)](https://packagist.org/packages/ergebnis/rector-rules)

This project provides a [`composer`](https://getcomposer.org) package with rules for [`rector/rector`](https://github.com/rectorphp/rector).

## Installation

Run

```sh
composer require --dev ergebnis/rector-rules
```

## Rules

<!-- BEGIN RULES -->

This project provides the following rules for [`rector/rector`](https://github.com/rectorphp/rector):

- [`Ergebnis\Rector\Rules\Expressions\Arrays\SortAssociativeArrayByKeyRector`](#expressionsarrayssortassociativearraybykeyrector)
- [`Ergebnis\Rector\Rules\Expressions\CallLikes\RemoveNamedArgumentForSingleParameterRector`](#expressionscalllikesremovenamedargumentforsingleparameterrector)
- [`Ergebnis\Rector\Rules\Expressions\Matches\SortMatchArmsByConditionalRector`](#expressionsmatchessortmatcharmsbyconditionalrector)
- [`Ergebnis\Rector\Rules\Faker\GeneratorPropertyFetchToMethodCallRector`](#fakergeneratorpropertyfetchtomethodcallrector)
- [`Ergebnis\Rector\Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector`](#filesreferencenamespacedsymbolsrelativetonamespaceprefixrector)
- [`Ergebnis\Rector\Rules\Files\RemoveAvoidableImportAliasRector`](#filesremoveavoidableimportaliasrector)
- [`Ergebnis\Rector\Rules\PHPUnit\ReplaceTestAttributeWithTestPrefixRector`](#phpunitreplacetestattributewithtestprefixrector)
- [`Ergebnis\Rector\Rules\Statements\Ifs\SplitGuardClauseByConditionRector`](#statementsifssplitguardclausebyconditionrector)

### Expressions\Arrays

#### `Expressions\Arrays\SortAssociativeArrayByKeyRector`

Sorts associative arrays by key.

```diff
 $data = [
+    'bar' => [
+        'quux' => 'quuz',
+        'quz' => 'qux',
+    ],
     'foo' => [
         'foo',
         'bar',
         'baz',
-    ],
-    'bar' => [
-        'quz' => 'qux',
-        'quux' => 'quuz',
     ],
 ];
```

💡 Find out more in the rule documentation for [`Expressions\Arrays\SortAssociativeArrayByKeyRector`](doc/rules/Expressions/Arrays/SortAssociativeArrayByKeyRector.md).

### Expressions\CallLikes

#### `Expressions\CallLikes\RemoveNamedArgumentForSingleParameterRector`

Removes named arguments for single-parameter function calls, method calls, and attributes.

```diff
-strlen(string: 'hello');
+strlen('hello');
```

💡 Find out more in the rule documentation for [`Expressions\CallLikes\RemoveNamedArgumentForSingleParameterRector`](doc/rules/Expressions/CallLikes/RemoveNamedArgumentForSingleParameterRector.md).

### Expressions\Matches

#### `Expressions\Matches\SortMatchArmsByConditionalRector`

Sorts match arms by conditional when the conditionals are all integers or all strings.

```diff
 match ($status) {
-    'pending' => handlePending(),
     'active' => handleActive(),
     'closed' => handleClosed(),
+    'pending' => handlePending(),
 };
```

💡 Find out more in the rule documentation for [`Expressions\Matches\SortMatchArmsByConditionalRector`](doc/rules/Expressions/Matches/SortMatchArmsByConditionalRector.md).

### Faker

#### `Faker\GeneratorPropertyFetchToMethodCallRector`

Replaces references to deprecated properties of Faker\Generator with method calls.

```diff
-$faker->address;
+$faker->address();
```

💡 Find out more in the rule documentation for [`Faker\GeneratorPropertyFetchToMethodCallRector`](doc/rules/Faker/GeneratorPropertyFetchToMethodCallRector.md).

### Files

#### `Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector`

Replaces references to namespaced symbols (classes, functions, constants) whose fully-qualified name starts with a namespace prefix so they are relative to that prefix.

```diff
-use Foo\Bar;
-use Foo\Bar\Baz\Qux;
+use Foo\Bar\Baz;
 
-new Bar\Baz\Qux\Quuz();
-new Qux\Quuz\Grauply();
+new Baz\Qux\Quuz();
+new Baz\Qux\Quuz\Grauply();
```

💡 Find out more in the rule documentation for [`Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector`](doc/rules/Files/ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector.md).

#### `Files\RemoveAvoidableImportAliasRector`

Removes aliases from imports of classes, namespaces, functions, and constants when the imported name is not otherwise in use.

```diff
 namespace App\Http;
 
-use App\Controller as Foo;
+use App\Controller;
 
 final class Router
 {
-    public function dashboard(): Foo\DashboardController
+    public function dashboard(): Controller\DashboardController
     {
     }
 }
```

💡 Find out more in the rule documentation for [`Files\RemoveAvoidableImportAliasRector`](doc/rules/Files/RemoveAvoidableImportAliasRector.md).

### PHPUnit

#### `PHPUnit\ReplaceTestAttributeWithTestPrefixRector`

Replaces #[Test] attributes with test method prefixes.

```diff
 use PHPUnit\Framework;
 
 final class SomeTest extends Framework\TestCase
 {
-    #[Framework\Attributes\Test]
-    public function onePlusOneShouldBeTwo(): void
+    public function testOnePlusOneShouldBeTwo(): void
     {
         self::assertSame(2, 1 + 1);
     }
 }
```

💡 Find out more in the rule documentation for [`PHPUnit\ReplaceTestAttributeWithTestPrefixRector`](doc/rules/PHPUnit/ReplaceTestAttributeWithTestPrefixRector.md).

### Statements\Ifs

#### `Statements\Ifs\SplitGuardClauseByConditionRector`

Splits guard clauses that combine conditions with || into one guard clause per condition.

```diff
-if ($value < 0 || $value > 100) {
+if ($value < 0) {
+    throw new \InvalidArgumentException('Value must be between 0 and 100.');
+}
+
+if ($value > 100) {
     throw new \InvalidArgumentException('Value must be between 0 and 100.');
 }
```

💡 Find out more in the rule documentation for [`Statements\Ifs\SplitGuardClauseByConditionRector`](doc/rules/Statements/Ifs/SplitGuardClauseByConditionRector.md).

<!-- END RULES -->

## Changelog

The maintainers of this project record notable changes to this project in a [changelog](CHANGELOG.md).

## Contributing

The maintainers of this project suggest following the [contribution guide](.github/CONTRIBUTING.md).

## Code of Conduct

The maintainers of this project ask contributors to follow the [code of conduct](https://github.com/ergebnis/.github/blob/main/CODE_OF_CONDUCT.md).

## General Support Policy

The maintainers of this project provide limited support.

## PHP Version Support Policy

This project currently supports the following PHP versions:

- [PHP 7.4](https://www.php.net/releases/#7.4.0) (has reached its end of life on November 28, 2022)
- [PHP 8.0](https://www.php.net/releases/#8.0.0) (has reached its end of life on November 26, 2023)
- [PHP 8.1](https://www.php.net/releases/#8.1.0) (has reached its end of life on December 31, 2025)
- [PHP 8.2](https://www.php.net/releases/#8.2.0) (has reached its end of life on December 31, 2026)
- [PHP 8.3](https://www.php.net/releases/#8.3.0)
- [PHP 8.4](https://www.php.net/releases/#8.4.0)
- [PHP 8.5](https://www.php.net/releases/#8.5.0)
- [PHP 8.6](https://www.php.net/releases/#8.6.0)

The maintainers of this project _may_ allow installation on a PHP version as soon as they become aware of it, but do not support it before its initial release.

The maintainers of this project add support for a PHP version following its initial release and _may_ drop support for a PHP version when it has reached its [end of life](https://www.php.net/supported-versions.php).

## Security Policy

This project has a [security policy](.github/SECURITY.md).

## License

This project uses the [MIT license](LICENSE.md).

## Social

Follow [@localheinz](https://x.com/intent/follow?screen_name=localheinz) and [@ergebnis](https://x.com/intent/follow?screen_name=ergebnis) on X.
