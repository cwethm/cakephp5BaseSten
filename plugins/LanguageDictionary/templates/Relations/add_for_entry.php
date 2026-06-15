<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $entry */
/** @var int $entryId */
/** @var \LanguageDictionary\Model\Entity\LexicalEntryRelation $relation */
/** @var \Cake\Collection\CollectionInterface|array $targetOptions */
$this->assign('title', __('Add Entry Relationship'));
?>
<div class="relations form content">
    <h2><?= __('Add Entry Relationship') ?></h2>

    <?= $this->Form->create($relation, ['url' => '/language-dictionary/lexical-entries/' . $entryId . '/relations']) ?>
    <fieldset>
        <?= $this->Form->control('target_id', ['options' => $targetOptions, 'empty' => __('-- select target entry --')]) ?>
        <?= $this->Form->control('relation_type_id', ['required' => false]) ?>
        <?= $this->Form->control('confidence_status_id', ['required' => false]) ?>
        <?= $this->Form->control('source_id', ['required' => false]) ?>
        <?= $this->Form->control('note', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('lock_version', ['required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Relationship'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Back to Entry'), '/language-dictionary/lexical-entries/' . $entryId . '/edit#relationships', ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
