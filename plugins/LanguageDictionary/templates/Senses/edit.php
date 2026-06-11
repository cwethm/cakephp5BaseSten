<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
/** @var \Cake\Collection\CollectionInterface $lexicalEntries */
$this->assign('title', __('Edit Sense #{0}', $sense->id));
?>
<div class="senses form content">
    <h3><?= __('Edit Sense') ?></h3>
    <?= $this->Form->create($sense) ?>
    <fieldset>
        <?= $this->Form->control('lexical_entry_id', ['options' => $lexicalEntries, 'empty' => __('-- select entry --')]) ?>
        <?= $this->Form->control('definition', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('order', ['type' => 'number', 'required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Sense'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
