<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $ldProperties
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Ld Property'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="ldProperties index large-9 medium-8 columns content">
    <h3><?= __('Ld Properties') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('linguistic_description_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lemon_attribute_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('value') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ldProperties as $ldProperty): ?>
            <tr>
                <td><?= $this->Number->format($ldProperty->id) ?></td>
                <td><?= $ldProperty->has('linguistic_description') ? $this->Html->link($ldProperty->linguistic_description->id, ['controller' => 'LinguisticDescriptions', 'action' => 'view', $ldProperty->linguistic_description->id]) : '' ?></td>
                <td><?= $ldProperty->has('lemon_attribute') ? $this->Html->link($ldProperty->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $ldProperty->lemon_attribute->id]) : '' ?></td>
                <td><?= h($ldProperty->value) ?></td>
                <td><?= h($ldProperty->created) ?></td>
                <td><?= h($ldProperty->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $ldProperty->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $ldProperty->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $ldProperty->id], ['confirm' => __('Are you sure you want to delete # {0}?', $ldProperty->id)]) ?>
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
