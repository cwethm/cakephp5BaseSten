<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
/** @var int $senseId */
/** @var \LanguageDictionary\Model\Entity\SenseRelation $relation */
/** @var \Cake\Collection\CollectionInterface|array $targetOptions */
$this->assign('title', __('Add Sense Relationship'));
?>
<div class="relations form content">
    <h2><?= __('Add Sense Relationship') ?></h2>

    <?= $this->Form->create($relation, ['url' => '/language-dictionary/senses/' . $senseId . '/relations']) ?>
    <fieldset>
        <?= $this->Form->control('target_id', ['options' => $targetOptions, 'empty' => __('-- select target sense --')]) ?>
        <?= $this->Form->control('relation_type_id', ['required' => false]) ?>
        <?= $this->Form->control('confidence_status_id', ['required' => false]) ?>
        <?= $this->Form->control('source_id', ['required' => false]) ?>
        <?= $this->Form->control('note', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('lock_version', ['required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Relationship'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Sense'),
        '/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#relationships',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
