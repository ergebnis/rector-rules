<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one || $two) {
        die('foo');
    }

    doSomething();
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one) {
        die('foo');
    }

    if ($two) {
        die('foo');
    }

    doSomething();
}
