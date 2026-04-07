<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $form
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Form'), ['action' => 'edit', $form->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Form'), ['action' => 'delete', $form->id], ['confirm' => __('Are you sure you want to delete # {0}?', $form->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Forms'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Form'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="forms view large-9 medium-8 columns content">
    <h3><?= h($form->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lexical Entry') ?></th>
            <td><?= $form->has('lexical_entry') ? $this->Html->link($form->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $form->lexical_entry->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Language') ?></th>
            <td><?= $form->has('language') ? $this->Html->link($form->language->name, ['controller' => 'Languages', 'action' => 'view', $form->language->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Form Type') ?></th>
            <td><?= h($form->form_type) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Written Representation') ?></th>
            <td><?= h($form->written_representation) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($form->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($form->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($form->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($form->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Linguistic Descriptions') ?></h4>
        <?php if (!empty($form->linguistic_descriptions)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Lexical Entry Id') ?></th>
                <th scope="col"><?= __('Sense Id') ?></th>
                <th scope="col"><?= __('Form Id') ?></th>
                <th scope="col"><?= __('Lemon Attribute Id') ?></th>
                <th scope="col"><?= __('Value') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($form->linguistic_descriptions as $linguisticDescriptions): ?>
            <tr>
                <td><?= h($linguisticDescriptions->id) ?></td>
                <td><?= h($linguisticDescriptions->lexical_entry_id) ?></td>
                <td><?= h($linguisticDescriptions->sense_id) ?></td>
                <td><?= h($linguisticDescriptions->form_id) ?></td>
                <td><?= h($linguisticDescriptions->lemon_attribute_id) ?></td>
                <td><?= h($linguisticDescriptions->value) ?></td>
                <td><?= h($linguisticDescriptions->created) ?></td>
                <td><?= h($linguisticDescriptions->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LinguisticDescriptions', 'action' => 'view', $linguisticDescriptions->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LinguisticDescriptions', 'action' => 'edit', $linguisticDescriptions->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LinguisticDescriptions', 'action' => 'delete', $linguisticDescriptions->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescriptions->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
