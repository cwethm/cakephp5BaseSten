<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionariesLexicalEntry
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Dictionaries Lexical Entry'), ['action' => 'edit', $dictionariesLexicalEntry->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Dictionaries Lexical Entry'), ['action' => 'delete', $dictionariesLexicalEntry->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dictionariesLexicalEntry->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries Lexical Entries'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionaries Lexical Entry'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="dictionariesLexicalEntries view large-9 medium-8 columns content">
    <h3><?= h($dictionariesLexicalEntry->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Dictionary') ?></th>
            <td><?= $dictionariesLexicalEntry->has('dictionary') ? $this->Html->link($dictionariesLexicalEntry->dictionary->name, ['controller' => 'Dictionaries', 'action' => 'view', $dictionariesLexicalEntry->dictionary->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lexical Entry') ?></th>
            <td><?= $dictionariesLexicalEntry->has('lexical_entry') ? $this->Html->link($dictionariesLexicalEntry->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $dictionariesLexicalEntry->lexical_entry->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($dictionariesLexicalEntry->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($dictionariesLexicalEntry->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($dictionariesLexicalEntry->modified) ?></td>
        </tr>
    </table>
</div>
