<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lemonValueSet
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Lemon Value Set'), ['action' => 'edit', $lemonValueSet->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Lemon Value Set'), ['action' => 'delete', $lemonValueSet->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lemonValueSet->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Value Sets'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Value Set'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="lemonValueSets view large-9 medium-8 columns content">
    <h3><?= h($lemonValueSet->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lemon Attribute') ?></th>
            <td><?= $lemonValueSet->has('lemon_attribute') ? $this->Html->link($lemonValueSet->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $lemonValueSet->lemon_attribute->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Set Name') ?></th>
            <td><?= h($lemonValueSet->set_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($lemonValueSet->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Label') ?></th>
            <td><?= h($lemonValueSet->label) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($lemonValueSet->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($lemonValueSet->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($lemonValueSet->modified) ?></td>
        </tr>
    </table>
</div>
