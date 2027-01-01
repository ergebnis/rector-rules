<?php

declare(strict_types=1);

namespace Ergebnis\Rector\Rules\Test\Fixture\Statements\Ifs\SplitGuardClauseByConditionRector;

foreach ($values as $one => $two) { ?>
    <?php if ($one || $two) { continue; } ?>
    <p>foo</p>
<?php } ?>
