<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
/** @var int $senseId */
/** @var \DigitalAssetManager\Model\Entity\Attachment $attachment */
/** @var \Cake\Collection\CollectionInterface|array $assetOptions */
$this->assign('title', __('Add Sense Attachment'));
?>
<div class="attachments form content">
    <h2><?= __('Add Sense Attachment') ?></h2>
    <p><?= __('This slice uses a temporary attachment workflow while DAM integration is being finalized.') ?></p>

    <?= $this->Form->create($attachment, ['url' => '/language-dictionary/senses/' . $senseId . '/attachments']) ?>
    <fieldset>
        <?= $this->Form->control('asset_id', ['options' => $assetOptions, 'empty' => __('-- select asset --')]) ?>
        <?= $this->Form->control('type', ['required' => false]) ?>
        <?= $this->Form->control('active', ['type' => 'checkbox']) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Attachment'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Sense'),
        '/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#media',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
