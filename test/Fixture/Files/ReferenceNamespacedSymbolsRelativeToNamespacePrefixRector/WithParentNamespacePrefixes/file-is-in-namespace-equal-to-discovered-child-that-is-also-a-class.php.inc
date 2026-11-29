<?php

namespace Symfony\Component\Form;

final class FormFactory
{
    public function create(\Symfony\Component\Form\FormBuilder $builder): \Symfony\Component\Form
    {
        return new \Symfony\Component\Form($builder);
    }
}

?>
-----
<?php

namespace Symfony\Component\Form;

use Symfony\Component\Form;

final class FormFactory
{
    public function create(FormBuilder $builder): Form
    {
        return new Form($builder);
    }
}

?>
