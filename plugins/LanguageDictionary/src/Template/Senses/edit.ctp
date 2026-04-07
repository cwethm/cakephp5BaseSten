<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $sense
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $sense->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $sense->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Senses'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="senses form large-9 medium-8 columns content">
    <?= $this->Form->create($sense) ?>
    <fieldset>
        <legend><?= __('Edit Sense') ?></legend>
        <?php
            echo $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries]);
            echo $this->Form->control('slug');
            echo $this->Form->control('entry_name');
            echo $this->Form->control('definition');
            echo $this->Form->control('coverimg');
            echo $this->Form->control('coversnd');
            echo $this->Form->control('reference');
            echo $this->Form->control('classification_categories._ids', ['options' => $classificationCategories]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
