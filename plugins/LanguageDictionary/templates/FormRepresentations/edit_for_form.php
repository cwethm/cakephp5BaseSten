<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\FormRepresentation $representation */
/** @var int $formId */
/** @var \Cake\Collection\CollectionInterface $representationTypes */
/** @var \Cake\Collection\CollectionInterface $languages */
$this->assign('title', __('Edit Representation: {0}', $representation->display_value ?: $representation->id));
?>
<div class="form-representations form content">
    <h2><?= __('Edit Representation') ?></h2>

    <?= $this->Form->create($representation, [
        'type' => 'patch',
        'url' => '/language-dictionary/forms/' . $formId . '/representations/' . $representation->id,
    ]) ?>
    <fieldset>
        <?= $this->Form->control('representation_type_id', ['options' => $representationTypes, 'empty' => __('-- legacy type --'), 'required' => false]) ?>
        <?= $this->Form->control('language_id', ['options' => $languages, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('value', ['value' => $representation->display_value, 'label' => __('Value')]) ?>
        <?= $this->Form->control('is_preferred', ['type' => 'checkbox']) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Representation'), ['class' => 'btn btn-primary']) ?>
    <?php if (!empty($representation->form)) : ?>
        <?= $this->Html->link(
            __('Back to Form'),
            '/language-dictionary/lexical-entries/' . $representation->form->lexical_entry_id . '/forms/' . $formId . '/edit#representations',
            ['class' => 'btn btn-outline-secondary ms-2'],
        ) ?>
    <?php endif; ?>
    <?= $this->Form->end() ?>
</div>
