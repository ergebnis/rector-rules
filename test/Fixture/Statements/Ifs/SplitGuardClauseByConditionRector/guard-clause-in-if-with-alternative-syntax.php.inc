<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three):
        if ($one || $two) {
            return;
        }

        doSomething();
    endif;
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three):
        if ($one) {
            return;
        }

        if ($two) {
            return;
        }

        doSomething();
    endif;
}
