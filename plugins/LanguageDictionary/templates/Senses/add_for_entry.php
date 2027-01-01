<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
/** @var int $entryId */
/** @var \Cake\Collection\CollectionInterface|array $workflowStatuses */
/** @var \Cake\Collection\CollectionInterface|array $visibilityStatuses */
$this->assign('title', __('Add Sense'));
?>
<div class="senses form content">
    <h2><?= __('Add Sense') ?></h2>
    <p><?= __('Lexical Entry: {0}', h($lexicalEntry->display_label ?: $lexicalEntry->id)) ?></p>

    <?= $this->Form->create($sense, [
        'type' => 'post',
        'url' => '/language-dictionary/lexical-entries/' . $entryId . '/senses',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('sense_order', ['required' => false]) ?>
        <?= $this->Form->control('workflow_status_id', ['options' => $workflowStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('visibility_status_id', ['options' => $visibilityStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('editorial_label', ['required' => false]) ?>
        <?= $this->Form->control('editorial_note', ['type' => 'textarea', 'required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Sense'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Entry'),
        '/language-dictionary/lexical-entries/' . $entryId . '/edit#senses',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
