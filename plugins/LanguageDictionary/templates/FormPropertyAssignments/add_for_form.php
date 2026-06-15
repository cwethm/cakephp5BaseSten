<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
/** @var int $formId */
/** @var \LanguageDictionary\Model\Entity\FormPropertyAssignment $assignment */
$this->assign('title', __('Add Form Property'));
?>
<div class="form-property-assignments form content">
    <h2><?= __('Add Form Property') ?></h2>
    <p><?= __('Form: {0}', h($form->written_representation ?: $form->id)) ?></p>

    <?php
    $lockErrors = $assignment->getError('lock_version');
    $lockMessage = '';
    if (is_array($lockErrors) && $lockErrors !== []) {
        foreach ($lockErrors as $value) {
            if (is_string($value)) {
                $lockMessage = $value;
                break;
            }
            if (!is_array($value)) {
                continue;
            }
            foreach ($value as $nested) {
                if (is_string($nested)) {
                    $lockMessage = $nested;
                    break 2;
                }
            }
        }
    }
    ?>
    <?php if ($lockMessage !== '') : ?>
        <div id="form-property-conflict-summary" class="alert alert-warning" role="alert">
            <?= h($lockMessage) ?>
        </div>
    <?php endif; ?>

    <?= $this->Form->create($assignment, [
        'id' => 'form-property-add-form-' . (int)$formId,
        'type' => 'post',
        'url' => '/language-dictionary/forms/' . $formId . '/properties',
        'data-sten-component' => 'ajax-form',
        'data-sten-key' => 'form-property-add-form',
        'data-sten-response-mode' => 'fragment',
        'data-sten-refresh-target' => '#form-' . $formId . '-properties',
        'data-sten-allowed-targets' => '#form-property-modal-body,#form-' . $formId . '-properties',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('property_uri', ['id' => 'form-property-uri', 'label' => __('Property URI')]) ?>
        <?= $this->Form->control('value_uri', ['id' => 'form-property-value-uri', 'label' => __('Value URI'), 'required' => false]) ?>
        <?= $this->Form->control('literal_value', ['id' => 'form-property-literal-value', 'type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->control('literal_language_tag', ['required' => false]) ?>
        <?= $this->Form->control('datatype_uri', ['required' => false]) ?>
        <?= $this->Form->control('source_id', ['required' => false]) ?>
        <?= $this->Form->hidden('lock_version', ['id' => 'form-property-lock-version']) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Property'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Form'),
        '/language-dictionary/lexical-entries/' . $form->lexical_entry_id . '/forms/' . $formId . '/edit#properties',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
