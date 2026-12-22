<?php

namespace App\Controller\User;

use App\Controller\DashboardAction;

final class E_ALL
{
}

final class EditAction
{
    /**
     * @var E_ALL
     */
    private $errorLevel;

    public function __construct(DashboardAction $dashboardAction)
    {
    }
}

?>
-----
<?php

namespace App\Controller\User;

use App\Controller;

final class E_ALL
{
}

final class EditAction
{
    /**
     * @var Controller\User\E_ALL
     */
    private $errorLevel;

    public function __construct(Controller\DashboardAction $dashboardAction)
    {
    }
}

?>
