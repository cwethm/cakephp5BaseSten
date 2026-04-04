<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $synonym
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $synonym->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $synonym->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Synonyms'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="synonyms form large-9 medium-8 columns content">
    <?= $this->Form->create($synonym) ?>
    <fieldset>
        <legend><?= __('Edit Synonym') ?></legend>
        <?php
            echo $this->Form->control('slug');
            echo $this->Form->control('dictionary_id', ['options' => $dictionaries, 'empty' => true]);
            echo $this->Form->control('language_id', ['options' => $languages, 'empty' => true]);
            echo $this->Form->control('approved');
            echo $this->Form->control('initial_primary');
            echo $this->Form->control('word_id', ['options' => $words]);
            echo $this->Form->control('synonym');
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
