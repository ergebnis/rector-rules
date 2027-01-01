<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three) {
        doSomething();
    } else {
        if ($one || $two) {
            return;
        }
    }

    doSomething();
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three) {
        doSomething();
    } else {
        if ($one) {
            return;
        }
        
        if ($two) {
            return;
        }
    }

    doSomething();
}
