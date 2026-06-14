<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\SenseDefinition $definition */
/** @var int $senseId */
/** @var \Cake\Collection\CollectionInterface|array $definitionTypes */
/** @var \Cake\Collection\CollectionInterface|array $languages */
/** @var \Cake\Collection\CollectionInterface|array $workflowStatuses */
/** @var \Cake\Collection\CollectionInterface|array $visibilityStatuses */
$this->assign('title', __('Edit Definition'));
?>
<div class="sense-definitions form content">
    <h2><?= __('Edit Definition') ?></h2>

    <?= $this->Form->create($definition, [
        'type' => 'patch',
        'url' => '/language-dictionary/senses/' . $senseId . '/definitions/' . $definition->id,
    ]) ?>
    <fieldset>
        <?= $this->Form->control('definition_type_id', ['options' => $definitionTypes, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('language_id', ['options' => $languages, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('text', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('is_preferred', ['type' => 'checkbox']) ?>
        <?= $this->Form->control('order_index', ['required' => false]) ?>
        <?= $this->Form->control('workflow_status_id', ['options' => $workflowStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('visibility_status_id', ['options' => $visibilityStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Definition'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Sense'),
        '/language-dictionary/lexical-entries/' . $definition->sense->lexical_entry_id . '/senses/' . $senseId . '/edit#definitions',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
