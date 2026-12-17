<?php
$hive = \Base::instance();

extract(component_props(
    required: ['line'],
    optional: ['class' => ''],
    props: get_defined_vars(),
)); ?>

<p class="<?= cc('text-black w-fit mx-auto text-sm relative before:h-px before:-rotate-15 before:origin-center before:bg-black before:absolute before:top-1/2 before:w-full', $class) ?>"><?= $line ?></p>
