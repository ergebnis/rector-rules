<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    switch ($three) {
        case 1:
            if ($one || $two) {
                break;
            }

            doSomething();
    }
}
-----
<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    switch ($three) {
        case 1:
            if ($one) {
                break;
            }

            if ($two) {
                break;
            }

            doSomething();
    }
}
