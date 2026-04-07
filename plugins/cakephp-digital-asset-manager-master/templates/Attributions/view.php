<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $attribution
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Attribution'), ['action' => 'edit', $attribution->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Attribution'), ['action' => 'delete', $attribution->id], ['confirm' => __('Are you sure you want to delete # {0}?', $attribution->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Attributions'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Attribution'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Assets'), ['controller' => 'Assets', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Asset'), ['controller' => 'Assets', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Contributors'), ['controller' => 'Contributors', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Contributor'), ['controller' => 'Contributors', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="attributions view large-9 medium-8 columns content">
    <h3><?= h($attribution->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Asset') ?></th>
            <td><?= $attribution->has('asset') ? $this->Html->link($attribution->asset->name, ['controller' => 'Assets', 'action' => 'view', $attribution->asset->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Contributor') ?></th>
            <td><?= $attribution->has('contributor') ? $this->Html->link($attribution->contributor->name, ['controller' => 'Contributors', 'action' => 'view', $attribution->contributor->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Type') ?></th>
            <td><?= h($attribution->type) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($attribution->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($attribution->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($attribution->modified) ?></td>
        </tr>
    </table>
</div>
