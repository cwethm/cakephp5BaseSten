<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lemonAttribute
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $lemonAttribute->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $lemonAttribute->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Value Sets'), ['controller' => 'LemonValueSets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Value Set'), ['controller' => 'LemonValueSets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Links'), ['controller' => 'LinguisticLinks', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Link'), ['controller' => 'LinguisticLinks', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lemonAttributes form large-9 medium-8 columns content">
    <?= $this->Form->create($lemonAttribute) ?>
    <fieldset>
        <legend><?= __('Edit Lemon Attribute') ?></legend>
        <?php
            echo $this->Form->control('lemon_class');
            echo $this->Form->control('module');
            echo $this->Form->control('model_class');
            echo $this->Form->control('name');
            echo $this->Form->control('type');
            echo $this->Form->control('entry_type');
            echo $this->Form->control('notes');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
