<?php

namespace App\Http;

use App\Controller as Foo;
use App\Controller\DashboardController;
use App\Controller\User\FindAction;

final class Router
{
    /**
     * @var FindAction
     */
    private $findAction;

    public function __construct(
        Foo\UserController $userController,
        DashboardController $dashboardController,
        FindAction $findAction,
        \App\Controller\SettingsController $settingsController
    ) {
        $this->findAction = $findAction;
    }
}

?>
-----
<?php

namespace App\Http;

use App\Controller as Foo;

final class Router
{
    /**
     * @var Foo\User\FindAction
     */
    private $findAction;

    public function __construct(
        Foo\UserController $userController,
        Foo\DashboardController $dashboardController,
        Foo\User\FindAction $findAction,
        Foo\SettingsController $settingsController
    ) {
        $this->findAction = $findAction;
    }
}

?>
