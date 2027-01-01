<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one || $two) {
        return;
    }

    if ($one || $three) {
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

    if ($two) {
        return;
    }

    if ($one) {
        return;
    }

    if ($three) {
        return;
    }

    doSomething();
}
