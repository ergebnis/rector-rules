<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three, $four)
{
    if ($three):
        if ($four):
            if ($one || $two) {
                return;
            }

            if ($one || $two) {
                return;
            }
        endif;
    else:
        doSomething();
    endif;
}
