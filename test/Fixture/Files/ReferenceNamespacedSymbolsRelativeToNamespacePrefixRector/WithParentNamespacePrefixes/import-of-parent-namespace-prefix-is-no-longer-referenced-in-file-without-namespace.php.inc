<?php

use Symfony\Component;

$request = Component\HttpFoundation\Request::createFromGlobals();

?>
-----
<?php

use Symfony\Component\HttpFoundation;

$request = HttpFoundation\Request::createFromGlobals();

?>
