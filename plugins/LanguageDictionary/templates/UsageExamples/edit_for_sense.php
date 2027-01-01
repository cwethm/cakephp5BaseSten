<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\UsageExample $example */
/** @var int $senseId */
/** @var \Cake\Collection\CollectionInterface|array $languages */
/** @var \Cake\Collection\CollectionInterface|array $languageVarieties */
/** @var \Cake\Collection\CollectionInterface|array $orthographies */
/** @var \Cake\Collection\CollectionInterface|array $visibilityStatuses */
$this->assign('title', __('Edit Usage Example'));
?>
<div class="usage-examples form content">
    <h2><?= __('Edit Usage Example') ?></h2>

    <?= $this->Form->create($example, [
        'type' => 'patch',
        'url' => '/language-dictionary/senses/' . $senseId . '/examples/' . $example->id,
    ]) ?>
    <fieldset>
        <?= $this->Form->control('language_id', [
            'id' => 'usage-example-language-id',
            'options' => $languages,
            'empty' => __('-- none --'),
            'required' => false,
            'data-sten-component' => 'dependent-field',
            'data-sten-endpoint' => '/language-dictionary/options/language-varieties',
            'data-sten-source-field' => 'language_id',
            'data-sten-target-field' => 'language_variety_id',
            'data-sten-empty-label' => __('-- none --'),
        ]) ?>
        <?= $this->Form->control('language_variety_id', [
            'id' => 'usage-example-language-variety-id',
            'options' => $languageVarieties,
            'empty' => __('-- none --'),
            'required' => false,
            'data-sten-component' => 'dependent-field',
            'data-sten-endpoint' => '/language-dictionary/options/orthographies',
            'data-sten-source-field' => 'language_variety_id',
            'data-sten-target-field' => 'orthography_id',
            'data-sten-pass-fields' => 'language_id',
            'data-sten-empty-label' => __('-- none --'),
        ]) ?>
        <?= $this->Form->control('orthography_id', [
            'id' => 'usage-example-orthography-id',
            'options' => $orthographies,
            'empty' => __('-- none --'),
            'required' => false,
        ]) ?>
        <?= $this->Form->control('text', ['type' => 'textarea']) ?>
        <?= $this->Form->control('translation', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('translation_language_id', ['options' => $languages, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('speaker_contributor_id', ['required' => false]) ?>
        <?= $this->Form->control('source_id', ['required' => false]) ?>
        <?= $this->Form->control('visibility_status_id', ['options' => $visibilityStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('order_index', ['required' => false]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Usage Example'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Sense'),
        '/language-dictionary/lexical-entries/' . $example->sense->lexical_entry_id . '/senses/' . $senseId . '/edit#examples',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
