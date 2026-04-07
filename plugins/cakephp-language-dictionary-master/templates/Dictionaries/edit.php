<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionary
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $dictionary->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $dictionary->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Buwords'), ['controller' => 'Buwords', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Buword'), ['controller' => 'Buwords', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Synonyms'), ['controller' => 'Synonyms', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Synonym'), ['controller' => 'Synonyms', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="dictionaries form large-9 medium-8 columns content">
    <?= $this->Form->create($dictionary) ?>
    <fieldset>
        <legend><?= __('Edit Dictionary') ?></legend>
        <?php
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('slug');
            echo $this->Form->control('tag_count');
            echo $this->Form->control('name');
            echo $this->Form->control('description');
            echo $this->Form->control('languages._ids', ['options' => $languages]);
            echo $this->Form->control('lexical_entries._ids', ['options' => $lexicalEntries]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
