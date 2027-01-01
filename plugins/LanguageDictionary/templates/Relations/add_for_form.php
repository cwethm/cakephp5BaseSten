<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
/** @var int $formId */
/** @var \LanguageDictionary\Model\Entity\FormRelation $relation */
/** @var \Cake\Collection\CollectionInterface|array $targetOptions */
$this->assign('title', __('Add Form Relationship'));
?>
<div class="relations form content">
    <h2><?= __('Add Form Relationship') ?></h2>

    <?= $this->Form->create($relation, ['url' => '/language-dictionary/forms/' . $formId . '/relations']) ?>
    <fieldset>
        <?= $this->Form->control('target_id', ['options' => $targetOptions, 'empty' => __('-- select target form --')]) ?>
        <?= $this->Form->control('relation_type_id', ['required' => false]) ?>
        <?= $this->Form->control('confidence_status_id', ['required' => false]) ?>
        <?= $this->Form->control('source_id', ['required' => false]) ?>
        <?= $this->Form->control('note', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('lock_version', ['required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Relationship'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Form'),
        '/language-dictionary/lexical-entries/' . $form->lexical_entry_id . '/forms/' . $formId . '/edit#relationships',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
