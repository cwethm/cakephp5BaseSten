<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $collectedAsset
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $collectedAsset->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $collectedAsset->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Collected Assets'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Assets'), ['controller' => 'Assets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Asset'), ['controller' => 'Assets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="collectedAssets form large-9 medium-8 columns content">
    <?= $this->Form->create($collectedAsset) ?>
    <fieldset>
        <legend><?= __('Edit Collected Asset') ?></legend>
        <?php
            echo $this->Form->control('asset_id', ['options' => $assets]);
            echo $this->Form->control('child_asset_id', ['options' => $collectedAsset]);
            echo $this->Form->control('collection_type');
            echo $this->Form->control('user_id', ['options' => $users]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
