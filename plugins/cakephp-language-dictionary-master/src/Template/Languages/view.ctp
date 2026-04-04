<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $language
 */
?>
<div class='container-fluid'>
	<div class="row">
<nav class="col-lg-3 col-md-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li class="ui-state-default"><?= $this->Html->link(__('Edit Language'), ['action' => 'edit', $language->id]) ?> </li>
        <li class="ui-state-default"><?= $this->Form->postLink(__('Delete Language'), ['action' => 'delete', $language->id], ['confirm' => __('Are you sure you want to delete # {0}?', $language->id)]) ?> </li>
        <li class="ui-state-default"><?= $this->Html->link(__('List Languages'), ['action' => 'index']) ?> </li>
        <li class="ui-state-default"><?= $this->Html->link(__('New Language'), ['action' => 'add']) ?> </li>
        <li class="ui-state-default"><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li class="ui-state-default"><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
        <li class="ui-state-default"><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?> </li>
        <li class="ui-state-default"><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="languages view col-lg-9 col-md-8 columns content">
    <h3><?= h($language->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($language->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Abbreviation') ?></th>
            <td><?= h($language->abbreviation) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Letters') ?></th>
            <td><?= h($language->letters) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Keyboard Characters') ?></th>
            <td><?= h($language->keyboard_characters) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($language->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($language->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($language->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Dictionaries') ?></h4>
        <?php if (!empty($language->dictionaries)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Tag Count') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($language->dictionaries as $dictionaries): ?>
            <tr>
                <td><?= h($dictionaries->id) ?></td>
                <td><?= h($dictionaries->user_id) ?></td>
                <td><?= h($dictionaries->slug) ?></td>
                <td><?= h($dictionaries->tag_count) ?></td>
                <td><?= h($dictionaries->name) ?></td>
                <td><?= h($dictionaries->description) ?></td>
                <td><?= h($dictionaries->created) ?></td>
                <td><?= h($dictionaries->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Dictionaries', 'action' => 'view', $dictionaries->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Dictionaries', 'action' => 'edit', $dictionaries->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Dictionaries', 'action' => 'delete', $dictionaries->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dictionaries->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
</div>
</div>
