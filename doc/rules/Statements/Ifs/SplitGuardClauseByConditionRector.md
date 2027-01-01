# `Statements\Ifs\SplitGuardClauseByConditionRector`

Splits guard clauses that combine conditions with || into one guard clause per condition.

## Examples

### Example

#### Configuration

```php
<?php

declare(strict_types=1);

use Ergebnis\Rector\Rules\Statements;
use Rector\Config;

return Config\RectorConfig::configure()->withRules([
    Statements\Ifs\SplitGuardClauseByConditionRector::class,
]);
```

#### Changes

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
