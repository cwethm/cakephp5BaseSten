<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $lemonValueSets
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Lemon Value Set'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lemonValueSets index large-9 medium-8 columns content">
    <h3><?= __('Lemon Value Sets') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lemon_attribute_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('set_name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('label') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lemonValueSets as $lemonValueSet): ?>
            <tr>
                <td><?= $this->Number->format($lemonValueSet->id) ?></td>
                <td><?= $lemonValueSet->has('lemon_attribute') ? $this->Html->link($lemonValueSet->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $lemonValueSet->lemon_attribute->id]) : '' ?></td>
                <td><?= h($lemonValueSet->set_name) ?></td>
                <td><?= h($lemonValueSet->name) ?></td>
                <td><?= h($lemonValueSet->label) ?></td>
                <td><?= h($lemonValueSet->created) ?></td>
                <td><?= h($lemonValueSet->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $lemonValueSet->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $lemonValueSet->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $lemonValueSet->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lemonValueSet->id)]) ?>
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
