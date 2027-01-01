<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one || array_filter($two, static function ($value) {
        // Ignore empty values.
        return $value !== null;
    })) {
        return;
    }

    doSomething();
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one) {
        return;
    }

    if (array_filter($two, static function ($value) {
        // Ignore empty values.
        return $value !== null;
    })) {
        return;
    }

    doSomething();
}
