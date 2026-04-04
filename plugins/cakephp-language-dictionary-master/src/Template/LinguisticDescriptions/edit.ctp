<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $linguisticDescription
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $linguisticDescription->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescription->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Forms'), ['controller' => 'Forms', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Form'), ['controller' => 'Forms', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="linguisticDescriptions form large-9 medium-8 columns content">
    <?= $this->Form->create($linguisticDescription) ?>
    <fieldset>
        <legend><?= __('Edit Linguistic Description') ?></legend>
        <?php
            echo $this->Form->control('form_id', ['options' => $forms]);
            echo $this->Form->control('lemon_attribute_id', ['options' => $lemonAttributes]);
            echo $this->Form->control('value');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
