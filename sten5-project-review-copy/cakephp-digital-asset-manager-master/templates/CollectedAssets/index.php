<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $collectedAssets
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Collected Asset'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Assets'), ['controller' => 'Assets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Asset'), ['controller' => 'Assets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="collectedAssets index large-9 medium-8 columns content">
    <h3><?= __('Collected Assets') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('asset_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('child_asset_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('collection_type') ?></th>
                <th scope="col"><?= $this->Paginator->sort('user_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($collectedAssets as $collectedAsset): ?>
            <tr>
                <td><?= $this->Number->format($collectedAsset->id) ?></td>
                <td><?= $collectedAsset->has('asset') ? $this->Html->link($collectedAsset->asset->name, ['controller' => 'Assets', 'action' => 'view', $collectedAsset->asset->id]) : '' ?></td>
                <td><?= $collectedAsset->has('collected_asset') ? $this->Html->link($collectedAsset->collected_asset->name, ['controller' => 'Assets', 'action' => 'view', $collectedAsset->collected_asset->id]) : '' ?></td>
                <td><?= h($collectedAsset->collection_type) ?></td>
                <td><?= $collectedAsset->has('user') ? $this->Html->link($collectedAsset->user->id, ['controller' => 'Users', 'action' => 'view', $collectedAsset->user->id]) : '' ?></td>
                <td><?= h($collectedAsset->created) ?></td>
                <td><?= h($collectedAsset->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $collectedAsset->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $collectedAsset->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $collectedAsset->id], ['confirm' => __('Are you sure you want to delete # {0}?', $collectedAsset->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
</div>
