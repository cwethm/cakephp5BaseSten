<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $sense
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Sense'), ['action' => 'edit', $sense->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Sense'), ['action' => 'delete', $sense->id], ['confirm' => __('Are you sure you want to delete # {0}?', $sense->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Senses'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Sense'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="senses view large-9 medium-8 columns content">
    <h3><?= h($sense->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Lexical Entry') ?></th>
            <td><?= $sense->has('lexical_entry') ? $this->Html->link($sense->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $sense->lexical_entry->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($sense->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Entry Name') ?></th>
            <td><?= h($sense->entry_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Reference') ?></th>
            <td><?= h($sense->reference) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($sense->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Coverimg') ?></th>
            <td><?= $this->Number->format($sense->coverimg) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Coversnd') ?></th>
            <td><?= $this->Number->format($sense->coversnd) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($sense->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($sense->modified) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Definition') ?></h4>
        <?= $this->Text->autoParagraph(h($sense->definition)); ?>
    </div>
    <div class="related">
        <h4><?= __('Related Classification Categories') ?></h4>
        <?php if (!empty($sense->classification_categories)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Lft') ?></th>
                <th scope="col"><?= __('Rght') ?></th>
                <th scope="col"><?= __('Parent Id') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($sense->classification_categories as $classificationCategories): ?>
            <tr>
                <td><?= h($classificationCategories->id) ?></td>
                <td><?= h($classificationCategories->lft) ?></td>
                <td><?= h($classificationCategories->rght) ?></td>
                <td><?= h($classificationCategories->parent_id) ?></td>
                <td><?= h($classificationCategories->name) ?></td>
                <td><?= h($classificationCategories->created) ?></td>
                <td><?= h($classificationCategories->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'ClassificationCategories', 'action' => 'view', $classificationCategories->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'ClassificationCategories', 'action' => 'edit', $classificationCategories->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'ClassificationCategories', 'action' => 'delete', $classificationCategories->id], ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategories->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Linguistic Descriptions') ?></h4>
        <?php if (!empty($sense->linguistic_descriptions)): ?>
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
            <?php foreach ($sense->linguistic_descriptions as $linguisticDescriptions): ?>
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
