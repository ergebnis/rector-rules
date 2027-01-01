<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two, $three)
{
    if ($one || $two) {
        return static function () use ($three) {
            if ($three === 1 || $three === 2) {
                return 'foo';
            }

            return 'bar';
        };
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
        return static function () use ($three) {
            if ($three === 1) {
                return 'foo';
            }

            if ($three === 2) {
                return 'foo';
            }

            return 'bar';
        };
    }

    if ($two) {
        return static function () use ($three) {
            if ($three === 1) {
                return 'foo';
            }

            if ($three === 2) {
                return 'foo';
            }

            return 'bar';
        };
    }

    doSomething();
}
