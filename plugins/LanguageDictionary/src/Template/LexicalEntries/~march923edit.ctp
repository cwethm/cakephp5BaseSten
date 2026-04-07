<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lexicalEntry
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $lexicalEntry->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $lexicalEntry->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Forms'), ['controller' => 'Forms', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Form'), ['controller' => 'Forms', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Legacy Words'), ['controller' => 'LegacyWords', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Legacy Word'), ['controller' => 'LegacyWords', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Links'), ['controller' => 'LinguisticLinks', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Link'), ['controller' => 'LinguisticLinks', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Word Lists'), ['controller' => 'WordLists', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word List'), ['controller' => 'WordLists', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lexicalEntries form large-9 medium-8 columns content">
    <?= $this->Form->create($lexicalEntry) ?>
    <fieldset>
        <legend><?= __('Edit Lexical Entry') ?></legend>
        <?php
            echo $this->Form->control('slug');
            echo $this->Form->control('entry_type');
            echo $this->Form->control('name');
            echo $this->Form->control('translated');
            echo $this->Form->control('part_of_speech');
            echo $this->Form->control('language_id', ['options' => $languages, 'empty' => true]);
            echo $this->Form->control('coverimg');
            echo $this->Form->control('coversound');
            echo $this->Form->control('tag_count');
            echo $this->Form->control('trashed', ['empty' => true]);
            echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
            echo $this->Form->control('created_by', ['options' => $users]);
            echo $this->Form->control('modified_by', ['options' => $users]);
            echo $this->Form->control('dictionaries._ids', ['options' => $dictionaries]);
            echo $this->Form->control('word_lists._ids', ['options' => $wordLists]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
