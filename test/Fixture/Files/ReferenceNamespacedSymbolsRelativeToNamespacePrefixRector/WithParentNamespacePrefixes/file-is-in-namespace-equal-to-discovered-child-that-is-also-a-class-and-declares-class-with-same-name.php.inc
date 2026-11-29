<?php

namespace Symfony\Component\Form;

final class Form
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

final class Form
{
    public function create(FormBuilder $builder): \Symfony\Component\Form
    {
        return new \Symfony\Component\Form($builder);
    }
}

?>
