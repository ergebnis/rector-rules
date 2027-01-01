<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three, $four)
{
    if ($three):
        doSomething();

        if ($one || $two):
            return;
        endif;
    endif;
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three, $four)
{
    if ($three):
        doSomething();

        if ($one) {
            return;
        }

        if ($two) {
            return;
        }
    endif;
}
