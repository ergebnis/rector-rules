<?php

namespace App\Http;

use App\{Controller as Foo, Controller\DashboardController};

final class Router
{
    public function __construct(
        Foo\UserController $userController,
        DashboardController $dashboardController
    ) {
    }
}

?>
-----
<?php

namespace App\Http;

use App\{Controller as Foo};

final class Router
{
    public function __construct(
        Foo\UserController $userController,
        Foo\DashboardController $dashboardController
    ) {
    }
}

?>
