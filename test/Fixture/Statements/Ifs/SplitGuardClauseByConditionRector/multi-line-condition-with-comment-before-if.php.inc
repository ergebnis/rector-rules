<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    // comment
    if (
        $one
        && $two
        || $three
    ) {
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
    // comment
    if (
        $one
        && $two
    ) {
        return;
    }

    if ($three) {
        return;
    }

    doSomething();
}
