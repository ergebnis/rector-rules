<?php

namespace App\Http;

use App\Controller as Foo;
use App\Controller\Foo\BarController;
use App\Controller\DashboardController;

final class Router
{
    public function __construct(
        BarController $barController,
        DashboardController $dashboardController
    ) {
    }
}

?>
-----
<?php

namespace App\Http;

use App\Controller as Foo;

final class Router
{
    public function __construct(
        Foo\Foo\BarController $barController,
        Foo\DashboardController $dashboardController
    ) {
    }
}

?>
