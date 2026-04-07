<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $form
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Forms'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="forms form large-9 medium-8 columns content">
    <?= $this->Form->create($form) ?>
    <fieldset>
        <legend><?= __('Add Form') ?></legend>
        <?php
           // echo $this->Form->control('slug');
            echo $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries]);
            echo $this->Form->hidden('language_id', ['value' => 1]);
            echo $this->Form->control('form_type');
            echo $this->Form->control('written_representation');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
