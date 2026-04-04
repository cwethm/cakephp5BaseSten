<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lexicalEntriesWordList
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries Word Lists'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Word Lists'), ['controller' => 'WordLists', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word List'), ['controller' => 'WordLists', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="lexicalEntriesWordLists form large-9 medium-8 columns content">
    <?= $this->Form->create($lexicalEntriesWordList, ['url'=>['action'=>'addEntriesTo']]) ?>
    <fieldset>
        <legend><?= __('Add Lexical Entries Word List') ?></legend>
        <?php
            echo $this->Form->control('lexical_entries._ids', ['options'=>$lexicalEntries,'type' => 'select', 'id'=>'entryautocompletefield', 'multiple'=>'multiple']);
            echo $this->Form->control('word_list_id', ['options' => $wordLists]);
            echo $this->Form->control('state');
            echo $this->Form->control('note');
            echo $this->Form->control('modified_by');
            echo $this->Form->control('created_by');
            echo $this->Form->control('trashed', ['empty' => true]);
            echo $this->Form->control('tag_count');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
<script>
$(document).ready(function() {
	$('#entryautocompletefield').tokenize2({
		dataSource: '/language-dictionary/lexical-entries-word-lists/add-auto-complete',
		dropdownMaxItems: 25
	}); 
});
</script>