<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $legacyWord
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $legacyWord->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $legacyWord->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Legacy Words'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="legacyWords form large-9 medium-8 columns content">
    <?= $this->Form->create($legacyWord) ?>
    <fieldset>
        <legend><?= __('Edit Legacy Word') ?></legend>
        <?php
            echo $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries]);
            echo $this->Form->control('denotes');
            echo $this->Form->control('other_form');
            echo $this->Form->control('category');
            echo $this->Form->control('joe');
            echo $this->Form->control('old_comments');
            echo $this->Form->control('serial_number');
            echo $this->Form->control('last_date_edit');
            echo $this->Form->control('dictionary_level');
            echo $this->Form->control('sample_sentence');
            echo $this->Form->control('subject_1');
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
