<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    doSomething(); // Foo.
    if ($one || $two) {
        return;
    }

    doSomethingElse();
}
