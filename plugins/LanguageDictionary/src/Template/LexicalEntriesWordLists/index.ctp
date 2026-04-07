<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $lexicalEntriesWordLists
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Lexical Entries Word List'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Word Lists'), ['controller' => 'WordLists', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word List'), ['controller' => 'WordLists', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lexicalEntriesWordLists index large-9 medium-8 columns content">
    <h3><?= __('Lexical Entries Word Lists') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lexical_entry_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('word_list_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('state') ?></th>
                <th scope="col"><?= $this->Paginator->sort('note') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('trashed') ?></th>
                <th scope="col"><?= $this->Paginator->sort('tag_count') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lexicalEntriesWordLists as $lexicalEntriesWordList): ?>
            <tr>
                <td><?= $this->Number->format($lexicalEntriesWordList->id) ?></td>
                <td><?= $lexicalEntriesWordList->has('lexical_entry') ? $this->Html->link($lexicalEntriesWordList->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $lexicalEntriesWordList->lexical_entry->id]) : '' ?></td>
                <td><?= $lexicalEntriesWordList->has('word_list') ? $this->Html->link($lexicalEntriesWordList->word_list->name, ['controller' => 'WordLists', 'action' => 'view', $lexicalEntriesWordList->word_list->id]) : '' ?></td>
                <td><?= h($lexicalEntriesWordList->state) ?></td>
                <td><?= h($lexicalEntriesWordList->note) ?></td>
                <td><?= $this->Number->format($lexicalEntriesWordList->modified_by) ?></td>
                <td><?= $this->Number->format($lexicalEntriesWordList->created_by) ?></td>
                <td><?= h($lexicalEntriesWordList->trashed) ?></td>
                <td><?= $this->Number->format($lexicalEntriesWordList->tag_count) ?></td>
                <td><?= h($lexicalEntriesWordList->created) ?></td>
                <td><?= h($lexicalEntriesWordList->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $lexicalEntriesWordList->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $lexicalEntriesWordList->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $lexicalEntriesWordList->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lexicalEntriesWordList->id)]) ?>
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
