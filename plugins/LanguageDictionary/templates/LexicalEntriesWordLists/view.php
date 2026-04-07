<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lexicalEntriesWordList
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Lexical Entries Word List'), ['action' => 'edit', $lexicalEntriesWordList->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Lexical Entries Word List'), ['action' => 'delete', $lexicalEntriesWordList->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lexicalEntriesWordList->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries Word Lists'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entries Word List'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('List Word Lists'), ['controller' => 'WordLists', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Word List'), ['controller' => 'WordLists', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="lexicalEntriesWordLists view large-9 medium-8 columns content">
    <h3><?= h($lexicalEntriesWordList->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lexical Entry') ?></th>
            <td><?= $lexicalEntriesWordList->has('lexical_entry') ? $this->Html->link($lexicalEntriesWordList->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $lexicalEntriesWordList->lexical_entry->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Word List') ?></th>
            <td><?= $lexicalEntriesWordList->has('word_list') ? $this->Html->link($lexicalEntriesWordList->word_list->name, ['controller' => 'WordLists', 'action' => 'view', $lexicalEntriesWordList->word_list->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('State') ?></th>
            <td><?= h($lexicalEntriesWordList->state) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Note') ?></th>
            <td><?= h($lexicalEntriesWordList->note) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($lexicalEntriesWordList->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($lexicalEntriesWordList->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($lexicalEntriesWordList->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tag Count') ?></th>
            <td><?= $this->Number->format($lexicalEntriesWordList->tag_count) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Trashed') ?></th>
            <td><?= h($lexicalEntriesWordList->trashed) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($lexicalEntriesWordList->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($lexicalEntriesWordList->modified) ?></td>
        </tr>
    </table>
</div>
