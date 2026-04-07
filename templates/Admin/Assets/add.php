<?php
/**
 * @var \App\Model\Entity\Asset $asset
 */
?>

<div class="assets form content">
    <?= $this->Form->create($asset, ['type' => 'file']) ?>
    <fieldset>
        <legend><?= __('Upload New Asset') ?></legend>

        <?= $this->Form->control('upload_file', [
            'type' => 'file',
            'label' => 'Choose File',
            'required' => true
        ]) ?>

    </fieldset>

    <?= $this->Form->button(__('Upload')) ?>
    <?= $this->Form->end() ?>
</div>
