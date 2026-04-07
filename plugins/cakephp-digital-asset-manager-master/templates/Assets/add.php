<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('List Assets'), ['action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('List Parent Assets'), ['controller' => 'Assets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Parent Asset'), ['controller' => 'Assets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Asset Types'), ['controller' => 'AssetTypes', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Asset Type'), ['controller' => 'AssetTypes', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Data Blobs'), ['controller' => 'DataBlobs', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Data Blob'), ['controller' => 'DataBlobs', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Tags'), ['controller' => 'Tags', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Collected Assets'), ['controller' => 'CollectedAssets', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Collected Asset'), ['controller' => 'CollectedAssets', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Meta Infos'), ['controller' => 'MetaInfos', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Meta Info'), ['controller' => 'MetaInfos', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="assets form large-9 medium-8 columns content">
    <?= $this->Form->create($asset) ?>
    <fieldset>
        <legend><?= __('Add Asset') ?></legend>
        <?php
            echo $this->Form->input('parent_id', ['options' => $parentAssets, 'empty' => true]);
            //echo $this->Form->input('slug');
            //echo $this->Form->input('tag_count');
            //echo $this->Form->input('user_id', ['options' => $users]);
            echo $this->Form->input('name');
            echo $this->Form->input('description');
            echo $this->Form->input('asset_type_id', ['options' => $assetTypes]);
            echo $this->Form->input('Tags');
            echo $this->Form->input('collected_assets._ids', ['options' => $collectedAssets]);
            echo $this->Form->input('meta_infos._ids', ['options' => $metaInfos]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
