<?php
/**
 * @var \App\View\AppView $this
 * @var \LanguageDictionary\Model\Entity\FormRepresentation $representation
 * @var int $formId
 * @var string $value
 * @var string $backUrl
 */
$this->assign('title', __('Add Representation'));
?>
<div class="form content">
    <h2><?= __('Add Representation') ?></h2>
    <?= $this->Form->create($representation, [
        'url' => '/language-dictionary/forms/' . $formId . '/representations/add',
    ]) ?>
    <?= $this->Form->control('value', [
        'label' => __('Value'),
        'value' => $value,
        'required' => true,
    ]) ?>
    <?= $this->Form->button(__('Save Representation'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Back to Form'), $backUrl, ['class' => 'btn btn-outline-secondary ms-2']) ?>
    <?= $this->Form->end() ?>
</div>
