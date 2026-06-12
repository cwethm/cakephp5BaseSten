<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $classificationCategoriesSense
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $classificationCategoriesSense->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategoriesSense->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Classification Categories Senses'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="classificationCategoriesSenses form large-9 medium-8 columns content">
    <?= $this->Form->create($classificationCategoriesSense) ?>
    <fieldset>
        <legend><?= __('Edit Classification Categories Sense') ?></legend>
        <?php
            echo $this->Form->control('sense_id', ['options' => $senses]);
            echo $this->Form->control('classification_category_id', ['options' => $classificationCategories]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
