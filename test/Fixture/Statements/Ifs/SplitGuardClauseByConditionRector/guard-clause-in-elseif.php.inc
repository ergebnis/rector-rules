<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three) {
        doSomething();
    } elseif ($four) {
        if ($one || $two) {
            return;
        }

        doSomethingElse();
    }
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($three) {
        doSomething();
    } elseif ($four) {
        if ($one) {
            return;
        }

        if ($two) {
            return;
        }

        doSomethingElse();
    }
}
