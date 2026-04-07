<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $assetType->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $assetType->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Asset Types'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Assets'), ['controller' => 'Assets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Asset'), ['controller' => 'Assets', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="assetTypes form large-9 medium-8 columns content">
    <?= $this->Form->create($assetType) ?>
    <fieldset>
        <legend><?= __('Edit Asset Type') ?></legend>
        <?php
            echo $this->Form->input('category');
            echo $this->Form->input('name');
            echo $this->Form->input('description');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
