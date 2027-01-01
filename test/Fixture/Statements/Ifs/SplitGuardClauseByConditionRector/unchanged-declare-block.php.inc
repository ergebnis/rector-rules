<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two)
{
    declare(ticks=1) {
        if ($one || $two) {
            return;
        }
    }

    doSomething();
}
