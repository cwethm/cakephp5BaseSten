<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AssetMetadata $metadata
 */
?>
<div class="assetMetadata form content">
    <h1>Edit Metadata</h1>

    <?= $this->Form->create($metadata) ?>
    <fieldset>
        <legend><?= __('Edit Metadata Entry') ?></legend>
        <?php
            echo $this->Form->control('predicate', [
                'label' => 'Field (e.g. dc:title)',
                'required' => true
            ]);
            echo $this->Form->control('value', [
                'label' => 'Value',
                'required' => true
            ]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Update Metadata')) ?>
    <?= $this->Form->end() ?>

    <div class="actions">
        <?= $this->Html->link('← Back to Asset', ['controller' => 'Assets', 'action' => 'view', $metadata->asset_id], ['class' => 'button']) ?>
    </div>
</div>
