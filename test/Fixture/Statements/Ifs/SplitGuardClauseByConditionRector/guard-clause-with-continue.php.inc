<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

foreach ($values as $one => $two) {
    if ($one || $two) {
        continue;
    }

    doSomething();
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

foreach ($values as $one => $two) {
    if ($one) {
        continue;
    }

    if ($two) {
        continue;
    }

    doSomething();
}
