<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\FormPropertyAssignment $assignment */
/** @var int $formId */
$this->assign('title', __('Edit Form Property'));
?>
<div class="form-property-assignments form content">
    <h2><?= __('Edit Form Property') ?></h2>

    <?= $this->Form->create($assignment, [
        'type' => 'patch',
        'url' => '/language-dictionary/forms/' . $formId . '/properties/' . $assignment->id,
    ]) ?>
    <fieldset>
        <?= $this->Form->control('property_uri', ['label' => __('Property URI')]) ?>
        <?= $this->Form->control('value_uri', ['label' => __('Value URI'), 'required' => false]) ?>
        <?= $this->Form->control('literal_value', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('literal_language_tag', ['required' => false]) ?>
        <?= $this->Form->control('datatype_uri', ['required' => false]) ?>
        <?= $this->Form->control('source_id', ['required' => false]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Property'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Form'),
        '/language-dictionary/lexical-entries/' . $assignment->form->lexical_entry_id . '/forms/' . $formId . '/edit#properties',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
