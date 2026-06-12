<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $classificationCategory
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $classificationCategory->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategory->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Parent Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Parent Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="classificationCategories form large-9 medium-8 columns content">
    <?= $this->Form->create($classificationCategory) ?>
    <fieldset>
        <legend><?= __('Edit Classification Category') ?></legend>
        <?php
            echo $this->Form->control('parent_id', ['options' => $parentClassificationCategories, 'empty' => true]);
            echo $this->Form->control('name');
            echo $this->Form->control('senses._ids', ['options' => $senses]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
