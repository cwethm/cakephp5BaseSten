<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $ldProperty
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Ld Property'), ['action' => 'edit', $ldProperty->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Ld Property'), ['action' => 'delete', $ldProperty->id], ['confirm' => __('Are you sure you want to delete # {0}?', $ldProperty->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Ld Properties'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Ld Property'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="ldProperties view large-9 medium-8 columns content">
    <h3><?= h($ldProperty->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Linguistic Description') ?></th>
            <td><?= $ldProperty->has('linguistic_description') ? $this->Html->link($ldProperty->linguistic_description->id, ['controller' => 'LinguisticDescriptions', 'action' => 'view', $ldProperty->linguistic_description->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lemon Attribute') ?></th>
            <td><?= $ldProperty->has('lemon_attribute') ? $this->Html->link($ldProperty->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $ldProperty->lemon_attribute->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Value') ?></th>
            <td><?= h($ldProperty->value) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($ldProperty->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($ldProperty->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($ldProperty->modified) ?></td>
        </tr>
    </table>
</div>
