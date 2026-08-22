<?php
declare(strict_types=1);

/** @var string $canaryValue */
$dynamicForm = $this->loadHelper('LemonTools.DynamicForm');
?>

<section data-canary="dynamic-form">
    <?= $dynamicForm->textField('canary[name]', $canaryValue, [
        'label' => 'Canary Name',
        'help' => 'DynamicFormHelper live canary only.',
    ]) ?>

    <?= $dynamicForm->selectControl('canary[status]', [
        'draft' => 'Draft',
        'active' => 'Active',
    ], 'active') ?>
</section>
