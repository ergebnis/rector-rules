<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three, $four)
{
    if ($three) {
        if ($one || $two) {
            return;
        }
    } else {
        doSomething();
    }
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three, $four)
{
    if ($three) {
        if ($one) {
            return;
        }
        
        if ($two) {
            return;
        }
    } else {
        doSomething();
    }
}
