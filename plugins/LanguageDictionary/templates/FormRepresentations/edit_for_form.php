<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\FormRepresentation $representation */
/** @var int $formId */
/** @var \Cake\Collection\CollectionInterface $representationTypes */
/** @var \Cake\Collection\CollectionInterface $languages */
/** @var \Cake\Collection\CollectionInterface|array $languageVarieties */
/** @var \Cake\Collection\CollectionInterface|array $orthographies */
/** @var bool|null $conflictRecovery */
/** @var array{outcome: string, resultingVersion: int|null}|null $writeOutcome */
// Script-enhanced conflict recovery (UX-S01 T09); the plain page keeps its own flow.
$conflictRecovery = !empty($conflictRecovery);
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
        <div id="representation-conflict-summary" class="alert alert-warning" role="alert" tabindex="-1">
            <?= h($lockMessage) ?>
            <?php if ($conflictRecovery) : ?>
                <p class="mb-2"><?= h(__(
                    'Your draft was based on version {0}. Nothing has been saved.',
                    (int)$representation->lock_version,
                )) ?></p>
                <div data-sten-conflict-recovery="true">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-sten-conflict-action="compare">
                        <?= __('Compare current version') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" data-sten-conflict-action="reapply">
                        <?= __('Reapply draft to fresh form') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-sten-conflict-action="discard">
                        <?= __('Discard my draft and use current') ?>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php
    $conflictAttributes = $conflictRecovery && $lockMessage !== '' ? [
        'data-sten-conflict' => 'true',
        'data-sten-draft-version' => (string)(int)$representation->lock_version,
    ] : [];
    // UX-S01 M6: correlated outcome of an outcome-unknown save, read with this editor.
    $outcomeAttributes = [];
    if (!empty($writeOutcome)) {
        $outcomeAttributes['data-sten-write-outcome'] = (string)$writeOutcome['outcome'];
        if ($writeOutcome['resultingVersion'] !== null) {
            $outcomeAttributes['data-sten-write-resulting-version'] = (string)(int)$writeOutcome['resultingVersion'];
        }
    }
    ?>
    <?= $this->Form->create($representation, $conflictAttributes + $outcomeAttributes + [
        'id' => 'representation-form-' . (int)$representation->id,
        'data-sten-current-url' => '/language-dictionary/forms/' . $formId
            . '/representations/' . (int)$representation->id . '/edit',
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
    <?= $this->Form->button(__('Save Representation'), [
        'class' => 'btn btn-primary',
        'disabled' => $conflictAttributes !== [],
    ]) ?>
    <?php if (!empty($representation->form)) : ?>
        <?= $this->Html->link(
            __('Back to Form'),
            '/language-dictionary/lexical-entries/' . $representation->form->lexical_entry_id . '/forms/' . $formId . '/edit#representations',
            ['class' => 'btn btn-outline-secondary ms-2', 'data-sten-modal-cancel' => 'true'],
        ) ?>
    <?php endif; ?>
    <?= $this->Form->end() ?>
</div>
