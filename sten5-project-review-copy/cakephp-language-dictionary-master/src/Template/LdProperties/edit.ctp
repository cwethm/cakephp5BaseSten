<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $ldProperty
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $ldProperty->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $ldProperty->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Ld Properties'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="ldProperties form large-9 medium-8 columns content">
    <?= $this->Form->create($ldProperty) ?>
    <fieldset>
        <legend><?= __('Edit Ld Property') ?></legend>
        <?php
            echo $this->Form->control('linguistic_description_id', ['options' => $linguisticDescriptions]);
            echo $this->Form->control('lemon_attribute_id', ['options' => $lemonAttributes]);
            echo $this->Form->control('value');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
