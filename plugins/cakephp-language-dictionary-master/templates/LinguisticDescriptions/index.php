<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $linguisticDescriptions
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Forms'), ['controller' => 'Forms', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Form'), ['controller' => 'Forms', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="linguisticDescriptions index large-9 medium-8 columns content">
    <h3><?= __('Linguistic Descriptions') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('form_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lemon_attribute_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('value') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($linguisticDescriptions as $linguisticDescription): ?>
            <tr>
                <td><?= $this->Number->format($linguisticDescription->id) ?></td>
                <td><?= $linguisticDescription->has('form') ? $this->Html->link($linguisticDescription->form->id, ['controller' => 'Forms', 'action' => 'view', $linguisticDescription->form->id]) : '' ?></td>
                <td><?= $linguisticDescription->has('lemon_attribute') ? $this->Html->link($linguisticDescription->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $linguisticDescription->lemon_attribute->id]) : '' ?></td>
                <td><?= h($linguisticDescription->value) ?></td>
                <td><?= h($linguisticDescription->created) ?></td>
                <td><?= h($linguisticDescription->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $linguisticDescription->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $linguisticDescription->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $linguisticDescription->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescription->id)]) ?>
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
