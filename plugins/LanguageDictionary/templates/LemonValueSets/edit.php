<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lemonValueSet
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $lemonValueSet->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $lemonValueSet->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Lemon Value Sets'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lemonValueSets form large-9 medium-8 columns content">
    <?= $this->Form->create($lemonValueSet) ?>
    <fieldset>
        <legend><?= __('Edit Lemon Value Set') ?></legend>
        <?php
            echo $this->Form->control('lemon_attribute_id', ['options' => $lemonAttributes]);
            echo $this->Form->control('set_name');
            echo $this->Form->control('name');
            echo $this->Form->control('label');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
