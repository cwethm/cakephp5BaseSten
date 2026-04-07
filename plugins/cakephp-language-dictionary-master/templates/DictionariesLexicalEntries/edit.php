<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionariesLexicalEntry
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $dictionariesLexicalEntry->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $dictionariesLexicalEntry->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Dictionaries Lexical Entries'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="dictionariesLexicalEntries form large-9 medium-8 columns content">
    <?= $this->Form->create($dictionariesLexicalEntry) ?>
    <fieldset>
        <legend><?= __('Edit Dictionaries Lexical Entry') ?></legend>
        <?php
            echo $this->Form->control('dictionary_id', ['options' => $dictionaries]);
            echo $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
