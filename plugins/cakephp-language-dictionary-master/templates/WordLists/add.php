<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $wordList
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Word Lists'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
    </ul>
</nav>
<div class="wordLists form large-9 medium-8 columns content">
    <?= $this->Form->create($wordList) ?>
    <fieldset>
        <legend><?= __('Add Word List') ?></legend>
        <?php
            echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
            echo $this->Form->control('list_type');
            echo $this->Form->control('name');
            echo $this->Form->control('description');
            echo $this->Form->control('tag_count');
            echo $this->Form->control('trashed', ['empty' => true]);
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
            echo $this->Form->control('lexical_entries._ids', ['options' => $lexicalEntries]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
