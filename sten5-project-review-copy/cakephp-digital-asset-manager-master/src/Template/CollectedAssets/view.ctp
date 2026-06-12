<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $collectedAsset
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Collected Asset'), ['action' => 'edit', $collectedAsset->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Collected Asset'), ['action' => 'delete', $collectedAsset->id], ['confirm' => __('Are you sure you want to delete # {0}?', $collectedAsset->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Collected Assets'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Collected Asset'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Assets'), ['controller' => 'Assets', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Asset'), ['controller' => 'Assets', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Collected Asset'), ['controller' => 'Assets', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Collected Asset'), ['controller' => 'Assets', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="collectedAssets view large-9 medium-8 columns content">
    <h3><?= h($collectedAsset->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Asset') ?></th>
            <td><?= $collectedAsset->has('asset') ? $this->Html->link($collectedAsset->asset->name, ['controller' => 'Assets', 'action' => 'view', $collectedAsset->asset->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Collected Asset') ?></th>
            <td><?= $collectedAsset->has('collected_asset') ? $this->Html->link($collectedAsset->collected_asset->name, ['controller' => 'Assets', 'action' => 'view', $collectedAsset->collected_asset->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Collection Type') ?></th>
            <td><?= h($collectedAsset->collection_type) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $collectedAsset->has('user') ? $this->Html->link($collectedAsset->user->id, ['controller' => 'Users', 'action' => 'view', $collectedAsset->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($collectedAsset->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($collectedAsset->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($collectedAsset->modified) ?></td>
        </tr>
    </table>
</div>
