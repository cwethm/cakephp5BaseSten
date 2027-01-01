<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
/** @var array<int|string, string> $languages */
/** @var array<int|string, string> $entryTypes */
/** @var array<int|string, string> $partsOfSpeech */
/** @var array<int|string, string> $workflowStatuses */
/** @var array<int|string, string> $visibilityStatuses */
/** @var bool $canAdd */
/** @var bool $schemaReady */
$this->assign('title', __('Add Lexical Entry'));
?>
<div class="lexical-entries form content">
    <h3><?= __('Add Lexical Entry') ?></h3>

    <?php if (!$canAdd) : ?>
        <p class="alert alert-warning" role="alert">
            <?= $schemaReady
                ? __(
                    'To add an entry, an administrator must configure at least one language, '
                    . 'entry type, workflow status, and visibility status.',
                )
                : __('Adding entries requires a database upgrade. Contact an administrator.') ?>
        </p>
    <?php endif; ?>

    <?= $this->Form->create($lexicalEntry) ?>
    <fieldset>
        <?= $this->Form->control('display_headword', ['label' => __('Headword'), 'required' => true]) ?>
        <?= $this->Form->control('language_id', ['options' => $languages, 'empty' => __('-- select language --')]) ?>
        <?= $this->Form->control('entry_type_id', ['options' => $entryTypes, 'empty' => true]) ?>
        <?= $this->Form->control('part_of_speech_id', ['options' => $partsOfSpeech, 'empty' => true]) ?>
        <?= $this->Form->control('workflow_status_id', ['options' => $workflowStatuses, 'empty' => true]) ?>
        <?= $this->Form->control('visibility_status_id', ['options' => $visibilityStatuses, 'empty' => true]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Entry'), ['class' => 'btn btn-primary', 'disabled' => !$canAdd]) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
