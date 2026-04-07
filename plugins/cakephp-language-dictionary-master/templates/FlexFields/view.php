<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $flexField
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Flex Field'), ['action' => 'edit', $flexField->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Flex Field'), ['action' => 'delete', $flexField->id], ['confirm' => __('Are you sure you want to delete # {0}?', $flexField->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Flex Fields'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Flex Field'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="flexFields view large-9 medium-8 columns content">
    <h3><?= h($flexField->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($flexField->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Word') ?></th>
            <td><?= $flexField->has('word') ? $this->Html->link($flexField->word->id, ['controller' => 'Words', 'action' => 'view', $flexField->word->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Flex Key') ?></th>
            <td><?= h($flexField->flex_key) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Flex Value') ?></th>
            <td><?= h($flexField->flex_value) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Second Value') ?></th>
            <td><?= h($flexField->second_value) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $flexField->has('user') ? $this->Html->link($flexField->user->id, ['controller' => 'Users', 'action' => 'view', $flexField->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($flexField->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($flexField->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($flexField->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Active') ?></th>
            <td><?= $flexField->active ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
</div>
