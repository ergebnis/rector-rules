<?php

namespace App;

use Symfony\Component;

final class Kernel
{
    public function handle(Component\HttpFoundation\Request $request): Component\HttpFoundation\Response
    {
        return Component\handle($request);
    }
}

?>
-----
<?php

namespace App;

use Symfony\Component;
use Symfony\Component\HttpFoundation;

final class Kernel
{
    public function handle(HttpFoundation\Request $request): HttpFoundation\Response
    {
        return Component\handle($request);
    }
}

?>
