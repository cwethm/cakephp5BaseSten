<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
/** @var \Cake\Collection\CollectionInterface $languages */
$this->assign('title', __('Edit Entry: {0}', $lexicalEntry->name));
?>
<div class="lexical-entries form content">
    <h3><?= __('Edit Lexical Entry') ?></h3>

    <?= $this->Form->create($lexicalEntry) ?>
    <fieldset>
        <?= $this->Form->control('name', ['label' => __('Headword')]) ?>
        <?= $this->Form->control('language_id', ['options' => $languages, 'empty' => __('-- select language --')]) ?>
        <?= $this->Form->control('part_of_speech', ['required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Entry'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
