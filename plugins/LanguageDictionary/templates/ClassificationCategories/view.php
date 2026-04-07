<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $classificationCategory
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Classification Category'), ['action' => 'edit', $classificationCategory->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Classification Category'), ['action' => 'delete', $classificationCategory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategory->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Classification Category'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Parent Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Parent Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Child Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Child Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="classificationCategories view large-9 medium-8 columns content">
    <h3><?= h($classificationCategory->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Parent Classification Category') ?></th>
            <td><?= $classificationCategory->has('parent_classification_category') ? $this->Html->link($classificationCategory->parent_classification_category->name, ['controller' => 'ClassificationCategories', 'action' => 'view', $classificationCategory->parent_classification_category->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($classificationCategory->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($classificationCategory->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lft') ?></th>
            <td><?= $this->Number->format($classificationCategory->lft) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Rght') ?></th>
            <td><?= $this->Number->format($classificationCategory->rght) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($classificationCategory->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($classificationCategory->modified) ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Senses') ?></h4>
        <?php if (!empty($classificationCategory->senses)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Lexical Entry Id') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Definition') ?></th>
                <th scope="col"><?= __('Coverimg') ?></th>
                <th scope="col"><?= __('Coversnd') ?></th>
                <th scope="col"><?= __('Reference') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($classificationCategory->senses as $senses): ?>
            <tr>
                <td><?= h($senses->id) ?></td>
                <td><?= h($senses->lexical_entry_id) ?></td>
                <td><?= h($senses->slug) ?></td>
                <td><?= h($senses->definition) ?></td>
                <td><?= h($senses->coverimg) ?></td>
                <td><?= h($senses->coversnd) ?></td>
                <td><?= h($senses->reference) ?></td>
                <td><?= h($senses->created) ?></td>
                <td><?= h($senses->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Senses', 'action' => 'view', $senses->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Senses', 'action' => 'edit', $senses->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Senses', 'action' => 'delete', $senses->id], ['confirm' => __('Are you sure you want to delete # {0}?', $senses->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Classification Categories') ?></h4>
        <?php if (!empty($classificationCategory->child_classification_categories)): ?>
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
            <?php foreach ($classificationCategory->child_classification_categories as $childClassificationCategories): ?>
            <tr>
                <td><?= h($childClassificationCategories->id) ?></td>
                <td><?= h($childClassificationCategories->lft) ?></td>
                <td><?= h($childClassificationCategories->rght) ?></td>
                <td><?= h($childClassificationCategories->parent_id) ?></td>
                <td><?= h($childClassificationCategories->name) ?></td>
                <td><?= h($childClassificationCategories->created) ?></td>
                <td><?= h($childClassificationCategories->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'ClassificationCategories', 'action' => 'view', $childClassificationCategories->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'ClassificationCategories', 'action' => 'edit', $childClassificationCategories->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'ClassificationCategories', 'action' => 'delete', $childClassificationCategories->id], ['confirm' => __('Are you sure you want to delete # {0}?', $childClassificationCategories->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
