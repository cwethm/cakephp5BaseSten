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
        <?= $this->Form->control('native_name', ['label' => __('Native Name'), 'required' => false]) ?>
        <?= $this->Form->control('bcp47_tag', ['label' => __('BCP 47 Tag'), 'required' => false]) ?>
        <?= $this->Form->control('iso_639_3', ['label' => __('ISO 639-3'), 'required' => false]) ?>
        <?= $this->Form->control('direction', [
            'label' => __('Direction'),
            'options' => [
                'ltr' => __('Left-to-right'),
                'rtl' => __('Right-to-left'),
                'ttb' => __('Top-to-bottom'),
            ],
            'empty' => false,
        ]) ?>
        <?= $this->Form->control('is_active', ['label' => __('Active')]) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Language'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
