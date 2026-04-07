<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $classificationCategoriesSense
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Classification Categories Sense'), ['action' => 'edit', $classificationCategoriesSense->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Classification Categories Sense'), ['action' => 'delete', $classificationCategoriesSense->id], ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategoriesSense->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Classification Categories Senses'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Classification Categories Sense'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="classificationCategoriesSenses view large-9 medium-8 columns content">
    <h3><?= h($classificationCategoriesSense->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Sense') ?></th>
            <td><?= $classificationCategoriesSense->has('sense') ? $this->Html->link($classificationCategoriesSense->sense->id, ['controller' => 'Senses', 'action' => 'view', $classificationCategoriesSense->sense->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Classification Category') ?></th>
            <td><?= $classificationCategoriesSense->has('classification_category') ? $this->Html->link($classificationCategoriesSense->classification_category->name, ['controller' => 'ClassificationCategories', 'action' => 'view', $classificationCategoriesSense->classification_category->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($classificationCategoriesSense->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($classificationCategoriesSense->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($classificationCategoriesSense->modified) ?></td>
        </tr>
    </table>
</div>
