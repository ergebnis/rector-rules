<?php

namespace App\Controller\User;

use App\Controller\DashboardAction;

final class EditAction
{
    /**
     * @var T_ECHO|T_PRINT
     */
    private $tokenKind;

    public function __construct(DashboardAction $dashboardAction)
    {
    }
}

?>
-----
<?php

namespace App\Controller\User;

use App\Controller;

final class EditAction
{
    /**
     * @var T_ECHO|T_PRINT
     */
    private $tokenKind;

    public function __construct(Controller\DashboardAction $dashboardAction)
    {
    }
}

?>
