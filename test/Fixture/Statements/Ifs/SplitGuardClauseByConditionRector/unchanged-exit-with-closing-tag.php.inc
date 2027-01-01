<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

function example($one, $two)
{
    if ($one || $two) return ?>
<p>foo</p>
<?php
}
