<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\FormRepresentation $representation */
/** @var int $formId */
/** @var \Cake\Collection\CollectionInterface $representationTypes */
/** @var \Cake\Collection\CollectionInterface $languages */
$this->assign('title', __('Edit Representation: {0}', $representation->display_value ?: $representation->id));
?>
<div class="form-representations form content">
    <h2><?= __('Edit Representation') ?></h2>

    <?php
    $lockErrors = $representation->getError('lock_version');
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
        <div id="representation-conflict-summary" class="alert alert-warning" role="alert">
            <?= h($lockMessage) ?>
        </div>
    <?php endif; ?>

    <?= $this->Form->create($representation, [
        'id' => 'representation-form-' . (int)$representation->id,
        'type' => 'patch',
        'url' => '/language-dictionary/forms/' . $formId . '/representations/' . $representation->id,
        'data-sten-component' => 'ajax-form',
        'data-sten-key' => 'representation-form',
        'data-sten-response-mode' => 'fragment',
        'data-sten-refresh-target' => '#form-' . $formId . '-representations',
        'data-sten-allowed-targets' => '#representation-modal-body,#form-' . $formId . '-representations',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('representation_type_id', [
            'id' => 'representation-type-id',
            'options' => $representationTypes,
            'empty' => __('-- legacy type --'),
            'required' => false,
        ]) ?>
        <?= $this->Form->control('language_id', [
            'id' => 'representation-language-id',
            'options' => $languages,
            'empty' => __('-- none --'),
            'required' => false,
        ]) ?>
        <?= $this->Form->control('value', [
            'id' => 'representation-value',
            'value' => $representation->display_value,
            'label' => __('Value'),
        ]) ?>
        <?= $this->Form->control('is_preferred', [
            'id' => 'representation-is-preferred',
            'type' => 'checkbox',
        ]) ?>
        <?= $this->Form->hidden('lock_version', ['id' => 'representation-lock-version']) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Representation'), ['class' => 'btn btn-primary']) ?>
    <?php if (!empty($representation->form)) : ?>
        <?= $this->Html->link(
            __('Back to Form'),
            '/language-dictionary/lexical-entries/' . $representation->form->lexical_entry_id . '/forms/' . $formId . '/edit#representations',
            ['class' => 'btn btn-outline-secondary ms-2'],
        ) ?>
    <?php endif; ?>
    <?= $this->Form->end() ?>
</div>
