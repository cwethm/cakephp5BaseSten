<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $flexField
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $flexField->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $flexField->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Flex Fields'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="flexFields form large-9 medium-8 columns content">
    <?= $this->Form->create($flexField) ?>
    <fieldset>
        <legend><?= __('Edit Flex Field') ?></legend>
        <?php
            echo $this->Form->control('slug');
            echo $this->Form->control('word_id', ['options' => $words]);
            echo $this->Form->control('flex_key');
            echo $this->Form->control('flex_value');
            echo $this->Form->control('second_value');
            echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
            echo $this->Form->control('active');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
