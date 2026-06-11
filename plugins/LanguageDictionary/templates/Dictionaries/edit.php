<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Dictionary $dictionary */
/** @var \Cake\Collection\CollectionInterface $languages */
$this->assign('title', __('Edit Dictionary: {0}', $dictionary->name));
?>
<div class="dictionaries form content">
    <h3><?= __('Edit Dictionary') ?></h3>

    <?= $this->Form->create($dictionary) ?>
    <fieldset>
        <?= $this->Form->control('name') ?>
        <?= $this->Form->control('description', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('languages._ids', [
            'label'    => __('Languages'),
            'options'  => $languages,
            'multiple' => 'checkbox',
            'required' => false,
        ]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Dictionary'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
