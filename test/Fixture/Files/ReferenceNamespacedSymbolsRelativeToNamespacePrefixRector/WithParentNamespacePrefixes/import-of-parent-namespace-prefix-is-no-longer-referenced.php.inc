<?php

namespace App;

use Symfony\Component;

final class Kernel
{
    public function handle(Component\HttpFoundation\Request $request): Component\HttpFoundation\Response
    {
        return new Component\HttpFoundation\JsonResponse([]);
    }
}

?>
-----
<?php

namespace App;

use Symfony\Component\HttpFoundation;

final class Kernel
{
    public function handle(HttpFoundation\Request $request): HttpFoundation\Response
    {
        return new HttpFoundation\JsonResponse([]);
    }
}

?>
