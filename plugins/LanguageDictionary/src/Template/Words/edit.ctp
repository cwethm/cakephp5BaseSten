<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $word
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $word->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $word->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Words'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Flex Fields'), ['controller' => 'FlexFields', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Flex Field'), ['controller' => 'FlexFields', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Synonyms'), ['controller' => 'Synonyms', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Synonym'), ['controller' => 'Synonyms', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Team Task Items'), ['controller' => 'TeamTaskItems', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Team Task Item'), ['controller' => 'TeamTaskItems', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="words form large-9 medium-8 columns content">
    <?= $this->Form->create($word) ?>
    <fieldset>
        <legend><?= __('Edit Word') ?></legend>
        <?php
            echo $this->Form->control('dictionary_id', ['options' => $dictionaries, 'empty' => true]);
            echo $this->Form->control('published');
            echo $this->Form->control('slug');
            echo $this->Form->control('tag_count');
            echo $this->Form->control('soft_delete');
            echo $this->Form->control('canonical_form');
            echo $this->Form->control('translateable_as');
            echo $this->Form->control('denotes');
            echo $this->Form->control('other_form');
            echo $this->Form->control('partofspeech');
            echo $this->Form->control('category');
            echo $this->Form->control('joe');
            echo $this->Form->control('old_comments');
            echo $this->Form->control('serial_number');
            echo $this->Form->control('last_date_edit');
            echo $this->Form->control('dictionary_level');
            echo $this->Form->control('sample_sentence');
            echo $this->Form->control('subject_1');
            echo $this->Form->control('coverimg');
            echo $this->Form->control('coversound');
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('created_by');
            echo $this->Form->control('modified_by');
            echo $this->Form->control('team_task_items._ids', ['options' => $teamTaskItems]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
