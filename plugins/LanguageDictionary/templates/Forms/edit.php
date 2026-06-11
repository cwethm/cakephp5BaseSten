<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
/** @var \Cake\Collection\CollectionInterface $lexicalEntries */
/** @var \Cake\Collection\CollectionInterface $languages */
$this->assign('title', __('Edit Form: {0}', $form->written_rep));
?>
<div class="forms form content">
    <h3><?= __('Edit Form') ?></h3>
    <?= $this->Form->create($form) ?>
    <fieldset>
        <?= $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries, 'empty' => __('-- select entry --')]) ?>
        <?= $this->Form->control('written_rep', ['label' => __('Written Representation')]) ?>
        <?= $this->Form->control('form_type', ['required' => false]) ?>
        <?= $this->Form->control('language_id', ['options' => $languages, 'empty' => __('-- select language --'), 'required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Form'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
