<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\FormRepresentation $representation */
/** @var int $formId */
/** @var \Cake\Collection\CollectionInterface $representationTypes */
/** @var \Cake\Collection\CollectionInterface $languages */
/** @var \Cake\Collection\CollectionInterface|array $languageVarieties */
/** @var \Cake\Collection\CollectionInterface|array $orthographies */
$this->assign('title', h(__('Edit Representation: {0}', $representation->display_value ?: $representation->id)));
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
            'data-sten-component' => 'dependent-field',
            'data-sten-endpoint' => '/language-dictionary/options/language-varieties',
            'data-sten-source-field' => 'language_id',
            'data-sten-target-field' => 'language_variety_id',
            'data-sten-empty-label' => __('-- none --'),
        ]) ?>
        <?= $this->Form->control('language_variety_id', [
            'id' => 'representation-language-variety-id',
            'options' => $languageVarieties,
            'empty' => __('-- none --'),
            'required' => false,
            'data-sten-component' => 'dependent-field',
            'data-sten-endpoint' => '/language-dictionary/options/orthographies',
            'data-sten-source-field' => 'language_variety_id',
            'data-sten-target-field' => 'orthography_id',
            'data-sten-pass-fields' => 'language_id',
            'data-sten-empty-label' => __('-- none --'),
        ]) ?>
        <?= $this->Form->control('orthography_id', [
            'id' => 'representation-orthography-id',
            'options' => $orthographies,
            'empty' => __('-- none --'),
            'required' => false,
        ]) ?>
        <?php
        // Redisplay the exact submitted draft; invalid values never reach the entity.
        $submittedValue = $this->getRequest()->getData('value');
        ?>
        <?= $this->Form->control('value', [
            'id' => 'representation-value',
            'value' => is_string($submittedValue) ? $submittedValue : $representation->display_value,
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
            ['class' => 'btn btn-outline-secondary ms-2', 'data-sten-modal-cancel' => 'true'],
        ) ?>
    <?php endif; ?>
    <?= $this->Form->end() ?>
</div>
