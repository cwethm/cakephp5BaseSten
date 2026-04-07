<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionariesLanguage
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Dictionaries Language'), ['action' => 'edit', $dictionariesLanguage->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Dictionaries Language'), ['action' => 'delete', $dictionariesLanguage->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dictionariesLanguage->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries Languages'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionaries Language'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="dictionariesLanguages view large-9 medium-8 columns content">
    <h3><?= h($dictionariesLanguage->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Dictionary') ?></th>
            <td><?= $dictionariesLanguage->has('dictionary') ? $this->Html->link($dictionariesLanguage->dictionary->name, ['controller' => 'Dictionaries', 'action' => 'view', $dictionariesLanguage->dictionary->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Language') ?></th>
            <td><?= $dictionariesLanguage->has('language') ? $this->Html->link($dictionariesLanguage->language->name, ['controller' => 'Languages', 'action' => 'view', $dictionariesLanguage->language->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($dictionariesLanguage->id) ?></td>
        </tr>
    </table>
</div>
