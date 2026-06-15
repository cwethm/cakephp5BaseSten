<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
/** @var int $entryId */
/** @var array<int, string> $attachmentOptions */
$this->assign('title', __('Edit Primary Media'));
?>
<div class="lexical-entries form content">
    <h2><?= __('Edit Primary Media') ?></h2>

    <?= $this->Form->create($lexicalEntry, [
        'type' => 'patch',
        'url' => '/language-dictionary/lexical-entries/' . $entryId . '/media',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('primary_image_attachment_id', [
            'options' => $attachmentOptions,
            'empty' => __('-- none --'),
            'required' => false,
        ]) ?>
        <?= $this->Form->control('primary_sound_attachment_id', [
            'options' => $attachmentOptions,
            'empty' => __('-- none --'),
            'required' => false,
        ]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Primary Media'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Back to Entry'), '/language-dictionary/lexical-entries/' . $entryId . '/edit#media', ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
