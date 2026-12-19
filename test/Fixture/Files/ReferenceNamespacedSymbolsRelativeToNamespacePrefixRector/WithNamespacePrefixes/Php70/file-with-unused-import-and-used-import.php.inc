<?php

namespace Example;

use App\Controller\User\CreateAction;
use App\Controller\User\FindAction;

final class Kernel
{
    public function dispatch(FindAction $findAction)
    {
    }
}

?>
-----
<?php

namespace Example;

use App\Controller\User\CreateAction;
use App\Controller;

final class Kernel
{
    public function dispatch(Controller\User\FindAction $findAction)
    {
    }
}

?>
