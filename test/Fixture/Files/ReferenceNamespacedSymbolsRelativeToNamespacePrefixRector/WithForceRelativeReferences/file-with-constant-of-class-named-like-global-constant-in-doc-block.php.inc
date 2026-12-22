<?php

namespace App\Controller\User;

use App\Controller\DashboardAction;

final class EditAction
{
    /**
     * @var E_WARNING::FOO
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

final class EditAction
{
    /**
     * @var Controller\User\E_WARNING::FOO
     */
    private $errorLevel;

    public function __construct(Controller\DashboardAction $dashboardAction)
    {
    }
}

?>
