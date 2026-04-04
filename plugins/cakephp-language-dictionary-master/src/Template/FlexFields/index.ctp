<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $flexFields
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Flex Field'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="flexFields index large-9 medium-8 columns content">
    <h3><?= __('Flex Fields') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('slug') ?></th>
                <th scope="col"><?= $this->Paginator->sort('word_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('flex_key') ?></th>
                <th scope="col"><?= $this->Paginator->sort('flex_value') ?></th>
                <th scope="col"><?= $this->Paginator->sort('second_value') ?></th>
                <th scope="col"><?= $this->Paginator->sort('user_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('active') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($flexFields as $flexField): ?>
            <tr>
                <td><?= $this->Number->format($flexField->id) ?></td>
                <td><?= h($flexField->slug) ?></td>
                <td><?= $flexField->has('word') ? $this->Html->link($flexField->word->id, ['controller' => 'Words', 'action' => 'view', $flexField->word->id]) : '' ?></td>
                <td><?= h($flexField->flex_key) ?></td>
                <td><?= h($flexField->flex_value) ?></td>
                <td><?= h($flexField->second_value) ?></td>
                <td><?= $flexField->has('user') ? $this->Html->link($flexField->user->id, ['controller' => 'Users', 'action' => 'view', $flexField->user->id]) : '' ?></td>
                <td><?= h($flexField->active) ?></td>
                <td><?= h($flexField->created) ?></td>
                <td><?= h($flexField->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $flexField->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $flexField->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $flexField->id], ['confirm' => __('Are you sure you want to delete # {0}?', $flexField->id)]) ?>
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
