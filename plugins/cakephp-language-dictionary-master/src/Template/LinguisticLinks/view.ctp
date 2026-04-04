<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $linguisticLink
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Linguistic Link'), ['action' => 'edit', $linguisticLink->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Linguistic Link'), ['action' => 'delete', $linguisticLink->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticLink->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Links'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Link'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="linguisticLinks view large-9 medium-8 columns content">
    <h3><?= h($linguisticLink->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lexical Entry') ?></th>
            <td><?= $linguisticLink->has('lexical_entry') ? $this->Html->link($linguisticLink->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $linguisticLink->lexical_entry->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('LinkedModel') ?></th>
            <td><?= h($linguisticLink->LinkedModel) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lemon Attribute') ?></th>
            <td><?= $linguisticLink->has('lemon_attribute') ? $this->Html->link($linguisticLink->lemon_attribute->name, ['controller' => 'LemonAttributes', 'action' => 'view', $linguisticLink->lemon_attribute->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($linguisticLink->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Fk Id') ?></th>
            <td><?= $this->Number->format($linguisticLink->fk_id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($linguisticLink->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($linguisticLink->modified) ?></td>
        </tr>
    </table>
</div>
