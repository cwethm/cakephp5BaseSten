<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $lemonAttributes
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Value Sets'), ['controller' => 'LemonValueSets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Value Set'), ['controller' => 'LemonValueSets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Links'), ['controller' => 'LinguisticLinks', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Link'), ['controller' => 'LinguisticLinks', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lemonAttributes index large-9 medium-8 columns content">
    <h3><?= __('Lemon Attributes') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lemon_class') ?></th>
                <th scope="col"><?= $this->Paginator->sort('module') ?></th>
                <th scope="col"><?= $this->Paginator->sort('model_class') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('type') ?></th>
                <th scope="col"><?= $this->Paginator->sort('entry_type') ?></th>
                <th scope="col"><?= $this->Paginator->sort('notes') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lemonAttributes as $lemonAttribute): ?>
            <tr>
                <td><?= $this->Number->format($lemonAttribute->id) ?></td>
                <td><?= h($lemonAttribute->lemon_class) ?></td>
                <td><?= h($lemonAttribute->module) ?></td>
                <td><?= h($lemonAttribute->model_class) ?></td>
                <td><?= h($lemonAttribute->name) ?></td>
                <td><?= h($lemonAttribute->type) ?></td>
                <td><?= h($lemonAttribute->entry_type) ?></td>
                <td><?= h($lemonAttribute->notes) ?></td>
                <td><?= h($lemonAttribute->created) ?></td>
                <td><?= h($lemonAttribute->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $lemonAttribute->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $lemonAttribute->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $lemonAttribute->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lemonAttribute->id)]) ?>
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
