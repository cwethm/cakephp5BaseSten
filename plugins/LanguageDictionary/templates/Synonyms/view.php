<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $synonym
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Synonym'), ['action' => 'edit', $synonym->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Synonym'), ['action' => 'delete', $synonym->id], ['confirm' => __('Are you sure you want to delete # {0}?', $synonym->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Synonyms'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Synonym'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="synonyms view large-9 medium-8 columns content">
    <h3><?= h($synonym->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($synonym->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Dictionary') ?></th>
            <td><?= $synonym->has('dictionary') ? $this->Html->link($synonym->dictionary->name, ['controller' => 'Dictionaries', 'action' => 'view', $synonym->dictionary->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Language') ?></th>
            <td><?= $synonym->has('language') ? $this->Html->link($synonym->language->name, ['controller' => 'Languages', 'action' => 'view', $synonym->language->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Word') ?></th>
            <td><?= $synonym->has('word') ? $this->Html->link($synonym->word->id, ['controller' => 'Words', 'action' => 'view', $synonym->word->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Synonym') ?></th>
            <td><?= h($synonym->synonym) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($synonym->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($synonym->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($synonym->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($synonym->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($synonym->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Approved') ?></th>
            <td><?= $synonym->approved ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Initial Primary') ?></th>
            <td><?= $synonym->initial_primary ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
