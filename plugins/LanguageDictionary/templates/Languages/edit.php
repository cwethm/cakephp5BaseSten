<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Language $language */
$this->assign('title', __('Edit Language: {0}', $language->name));
?>
<div class="languages form content">
    <h3><?= __('Edit Language') ?></h3>

    <?= $this->Form->create($language) ?>
    <fieldset>
        <?= $this->Form->control('name', ['label' => __('Name')]) ?>
        <?= $this->Form->control('iso_code', ['label' => __('ISO Code'), 'required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Language'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
