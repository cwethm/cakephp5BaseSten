<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $linguisticDescription
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Linguistic Description'), ['action' => 'edit', $linguisticDescription->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Linguistic Description'), ['action' => 'delete', $linguisticDescription->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescription->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Forms'), ['controller' => 'Forms', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Form'), ['controller' => 'Forms', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="linguisticDescriptions view large-9 medium-8 columns content">
    <h3><?= h($linguisticDescription->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Form') ?></th>
            <td><?= $linguisticDescription->has('form') ? $this->Html->link($linguisticDescription->form->id, ['controller' => 'Forms', 'action' => 'view', $linguisticDescription->form->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lemon Attribute') ?></th>
            <td><?= $linguisticDescription->has('lemon_attribute') ? $this->Html->link($linguisticDescription->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $linguisticDescription->lemon_attribute->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Value') ?></th>
            <td><?= h($linguisticDescription->value) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($linguisticDescription->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($linguisticDescription->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($linguisticDescription->modified) ?></td>
        </tr>
    </table>
</div>
