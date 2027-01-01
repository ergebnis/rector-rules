<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    doSomething();

    if ($one || $two) {
        return;
    }

    if ($one || $three) {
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

    if ($one) {
        return;
    }

    if ($three) {
        return;
    }

    doSomethingElse();
}
