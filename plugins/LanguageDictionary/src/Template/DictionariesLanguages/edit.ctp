<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionariesLanguage
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $dictionariesLanguage->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $dictionariesLanguage->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Dictionaries Languages'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="dictionariesLanguages form large-9 medium-8 columns content">
    <?= $this->Form->create($dictionariesLanguage) ?>
    <fieldset>
        <legend><?= __('Edit Dictionaries Language') ?></legend>
        <?php
            echo $this->Form->control('dictionary_id', ['options' => $dictionaries]);
            echo $this->Form->control('language_id', ['options' => $languages]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
