<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $legacyWord
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Legacy Word'), ['action' => 'edit', $legacyWord->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Legacy Word'), ['action' => 'delete', $legacyWord->id], ['confirm' => __('Are you sure you want to delete # {0}?', $legacyWord->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Legacy Words'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Legacy Word'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="legacyWords view large-9 medium-8 columns content">
    <h3><?= h($legacyWord->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lexical Entry') ?></th>
            <td><?= $legacyWord->has('lexical_entry') ? $this->Html->link($legacyWord->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $legacyWord->lexical_entry->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Denotes') ?></th>
            <td><?= h($legacyWord->denotes) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Other Form') ?></th>
            <td><?= h($legacyWord->other_form) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Category') ?></th>
            <td><?= h($legacyWord->category) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Joe') ?></th>
            <td><?= h($legacyWord->joe) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Old Comments') ?></th>
            <td><?= h($legacyWord->old_comments) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Serial Number') ?></th>
            <td><?= h($legacyWord->serial_number) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Last Date Edit') ?></th>
            <td><?= h($legacyWord->last_date_edit) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Dictionary Level') ?></th>
            <td><?= h($legacyWord->dictionary_level) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Sample Sentence') ?></th>
            <td><?= h($legacyWord->sample_sentence) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Subject 1') ?></th>
            <td><?= h($legacyWord->subject_1) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $legacyWord->has('user') ? $this->Html->link($legacyWord->user->id, ['controller' => 'Users', 'action' => 'view', $legacyWord->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($legacyWord->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($legacyWord->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($legacyWord->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($legacyWord->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($legacyWord->modified) ?></td>
        </tr>
    </table>
</div>
