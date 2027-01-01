<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if (
        $one instanceof \stdClass
        || $two === null
        || \in_array($three, [
            1,
            2,
        ], true)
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
    if ($one instanceof \stdClass) {
        return;
    }

    if ($two === null) {
        return;
    }

    if (\in_array($three, [
        1,
        2,
    ], true)) {
        return;
    }

    doSomething();
}
