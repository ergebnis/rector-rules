<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three) {
        doSomething();
    } else /* foo */ if ($one || $two) {
        return;
    }

    doSomething();
}
