<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    doSomething();

    if ($one || $two) {
        return;
    }

    doSomethingElse();
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    doSomething();

    if ($one) {
        return;
    }

    if ($two) {
        return;
    }

    doSomethingElse();
}
