<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $attributions
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Attribution'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Assets'), ['controller' => 'Assets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Asset'), ['controller' => 'Assets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Contributors'), ['controller' => 'Contributors', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Contributor'), ['controller' => 'Contributors', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="attributions index large-9 medium-8 columns content">
    <h3><?= __('Attributions') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('asset_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('contributor_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('type') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attributions as $attribution): ?>
            <tr>
                <td><?= $this->Number->format($attribution->id) ?></td>
                <td><?= $attribution->has('asset') ? $this->Html->link($attribution->asset->name, ['controller' => 'Assets', 'action' => 'view', $attribution->asset->id]) : '' ?></td>
                <td><?= $attribution->has('contributor') ? $this->Html->link($attribution->contributor->name, ['controller' => 'Contributors', 'action' => 'view', $attribution->contributor->id]) : '' ?></td>
                <td><?= h($attribution->type) ?></td>
                <td><?= h($attribution->created) ?></td>
                <td><?= h($attribution->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $attribution->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $attribution->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $attribution->id], ['confirm' => __('Are you sure you want to delete # {0}?', $attribution->id)]) ?>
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
