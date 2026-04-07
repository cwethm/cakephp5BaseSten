<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $linguisticLink
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $linguisticLink->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticLink->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Linguistic Links'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lemon Attributes'), ['controller' => 'LemonAttributes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lemon Attribute'), ['controller' => 'LemonAttributes', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="linguisticLinks form large-9 medium-8 columns content">
    <?= $this->Form->create($linguisticLink) ?>
    <fieldset>
        <legend><?= __('Edit Linguistic Link') ?></legend>
        <?php
            echo $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries]);
            echo $this->Form->control('fk_id');
            echo $this->Form->control('LinkedModel');
            echo $this->Form->control('lemon_attribute_id', ['options' => $lemonAttributes]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
