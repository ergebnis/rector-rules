<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one || $two) {
        throw new \InvalidArgumentException(\sprintf(
            'foo %s',
            $three,
        ));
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
        throw new \InvalidArgumentException(\sprintf(
            'foo %s',
            $three,
        ));
    }

    if ($two) {
        throw new \InvalidArgumentException(\sprintf(
            'foo %s',
            $three,
        ));
    }

    doSomething();
}
