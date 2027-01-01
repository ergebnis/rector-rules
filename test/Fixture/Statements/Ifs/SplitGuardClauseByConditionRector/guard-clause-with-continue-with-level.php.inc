<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

foreach ($lists as $values) {
    foreach ($values as $one => $two) {
        if ($one || $two) {
            continue 2;
        }

        doSomething();
    }
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

foreach ($lists as $values) {
    foreach ($values as $one => $two) {
        if ($one) {
            continue 2;
        }

        if ($two) {
            continue 2;
        }

        doSomething();
    }
}
