<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $wordLists
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Word List'), ['action' => 'add']) ?></li> 
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
    </ul>
</nav>
<div class="wordLists index large-9 medium-8 columns content">
    <h3><?= __('Word Lists') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th> 
                <th scope="col"><?= $this->Paginator->sort('user_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('list_type') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('description') ?></th>
                <th scope="col"><?= $this->Paginator->sort('tag_count') ?></th>
                <th scope="col"><?= $this->Paginator->sort('trashed') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($wordLists as $wordList): ?>
            <tr>
                <td><?= $this->Number->format($wordList->id) ?></td> 
                <td><?= $wordList->has('user') ? $this->Html->link($wordList->user->id, ['controller' => 'Users', 'action' => 'view', $wordList->user->id]) : '' ?></td>
                <td><?= h($wordList->list_type) ?></td>
                <td><?= h($wordList->name) ?></td>
                <td><?= h($wordList->description) ?></td>
                <td><?= $this->Number->format($wordList->tag_count) ?></td>
                <td><?= h($wordList->trashed) ?></td>
                <td><?= $this->Number->format($wordList->created_by) ?></td>
                <td><?= $this->Number->format($wordList->modified_by) ?></td>
                <td><?= h($wordList->created) ?></td>
                <td><?= h($wordList->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $wordList->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $wordList->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $wordList->id], ['confirm' => __('Are you sure you want to delete # {0}?', $wordList->id)]) ?>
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
