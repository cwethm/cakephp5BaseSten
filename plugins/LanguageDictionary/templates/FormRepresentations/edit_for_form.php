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
/** @var bool|null $plainConflict */
/** @var bool|null $plainFallbackDraft */
/** @var \LanguageDictionary\Model\Entity\FormRepresentation|null $currentRepresentation */
/** @var \LanguageDictionary\Model\Entity\FormRepresentation|null $reapplyRepresentation */
/** @var mixed $plainDraftValue */
/** @var array<int|string, string> $currentLanguageVarieties */
/** @var array<int|string, string> $currentOrthographies */
// Script-enhanced conflict recovery (UX-S01 T09); the plain page keeps its own flow.
$conflictRecovery = !empty($conflictRecovery);
$plainConflict = !empty($plainConflict);
$plainFallbackDraft = !empty($plainFallbackDraft);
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
        <div id="representation-conflict-summary" class="alert alert-warning" role="alert" tabindex="-1">
            <?= h($lockMessage) ?>
            <?php if ($conflictRecovery) : ?>
                <p class="mb-2"><?= h(__(
                    'Your draft was based on version {0}. Nothing has been saved.',
                    (int)$representation->lock_version,
                )) ?></p>
                <div data-sten-conflict-recovery="true">
                    <button type="button" class="btn btn-sm btn-outline-dark" data-sten-conflict-action="compare">
                        <?= __('Compare current version') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" data-sten-conflict-action="reapply">
                        <?= __('Reapply draft to fresh form') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" data-sten-conflict-action="discard">
                        <?= __('Discard my draft and use current') ?>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php elseif ($representation->hasErrors()) : ?>
        <p class="visually-hidden" role="alert"><?= __('Please correct the errors in the form.') ?></p>
    <?php endif; ?>

    <?php if ($plainConflict && $currentRepresentation !== null && $reapplyRepresentation !== null) : ?>
        <?php
        $currentValue = (string)$currentRepresentation->display_value;
        $typeId = $currentRepresentation->representation_type_id;
        $currentLanguageId = $currentRepresentation->language_id;
        $varietyId = $currentRepresentation->language_variety_id;
        $orthographyId = $currentRepresentation->orthography_id;
        ?>
        <section data-sten-plain-conflict="true" aria-labelledby="representation-plain-conflict-heading">
            <h3 id="representation-plain-conflict-heading"><?= __('Compare and reapply') ?></h3>
            <p>
                <?= __('Nothing has been saved. Review the current record and choose whether to reapply your draft.') ?>
            </p>
            <dl class="row">
                <dt class="col-sm-3"><?= __('Current value') ?></dt>
                <dd class="col-sm-9" data-sten-current-value><?= h($currentValue) ?></dd>
                <dt class="col-sm-3"><?= __('Current representation type') ?></dt>
                <dd class="col-sm-9" data-sten-current-type><?= h($typeId === null
                    ? $currentRepresentation->representation_type
                    : ($representationTypes[$typeId] ?? __('Unknown (ID: {0})', $typeId))) ?></dd>
                <dt class="col-sm-3"><?= __('Current language') ?></dt>
                <dd class="col-sm-9" data-sten-current-language><?= h($currentLanguageId === null
                    ? __('-- none --')
                    : ($languages[$currentLanguageId] ?? __('Unknown (ID: {0})', $currentLanguageId))) ?></dd>
                <dt class="col-sm-3"><?= __('Current language variety') ?></dt>
                <dd class="col-sm-9" data-sten-current-variety><?= h($varietyId === null
                    ? __('-- none --')
                    : ($currentLanguageVarieties[$varietyId] ?? __('Unknown (ID: {0})', $varietyId))) ?></dd>
                <dt class="col-sm-3"><?= __('Current orthography') ?></dt>
                <dd class="col-sm-9" data-sten-current-orthography><?= h($orthographyId === null
                    ? __('-- none --')
                    : ($currentOrthographies[$orthographyId] ?? __('Unknown (ID: {0})', $orthographyId))) ?></dd>
                <dt class="col-sm-3"><?= __('Currently preferred') ?></dt>
                <dd class="col-sm-9" data-sten-current-preferred><?= $currentRepresentation->is_preferred
                    ? __('Yes')
                    : __('No') ?></dd>
                <dt class="col-sm-3"><?= __('Your submitted draft') ?></dt>
                <dd class="col-sm-9" data-sten-draft-value><?= h(is_string($plainDraftValue)
                    ? $plainDraftValue
                    : (string)$representation->display_value) ?></dd>
                <dt class="col-sm-3"><?= __('Current version') ?></dt>
                <dd class="col-sm-9"><?= h((string)(int)$currentRepresentation->lock_version) ?></dd>
                <dt class="col-sm-3"><?= __('Draft version') ?></dt>
                <dd class="col-sm-9"><?= h((string)(int)$representation->lock_version) ?></dd>
            </dl>

            <?= $this->Form->create($reapplyRepresentation, [
                'id' => 'representation-reapply-form',
                'type' => 'patch',
                'url' => '/language-dictionary/forms/' . $formId . '/representations/' . (int)$representation->id,
            ]) ?>
            <fieldset>
                <?= $this->Form->control('representation_type_id', [
                    'id' => 'representation-reapply-type-id',
                    'options' => $representationTypes,
                    'empty' => __('-- legacy type --'),
                    'required' => false,
                ]) ?>
                <?= $this->Form->control('language_id', [
                    'id' => 'representation-reapply-language-id',
                    'options' => $languages,
                    'empty' => __('-- none --'),
                    'required' => false,
                ]) ?>
                <?= $this->Form->control('language_variety_id', [
                    'id' => 'representation-reapply-language-variety-id',
                    'options' => $languageVarieties,
                    'empty' => __('-- none --'),
                    'required' => false,
                ]) ?>
                <?= $this->Form->control('orthography_id', [
                    'id' => 'representation-reapply-orthography-id',
                    'options' => $orthographies,
                    'empty' => __('-- none --'),
                    'required' => false,
                ]) ?>
                <?= $this->element('LanguageDictionary.FormRepresentations/value_field', [
                    'id' => 'representation-reapply-value',
                    'value' => is_string($plainDraftValue)
                        ? $plainDraftValue
                        : $reapplyRepresentation->display_value,
                ]) ?>
                <?= $this->Form->control('is_preferred', [
                    'id' => 'representation-reapply-is-preferred',
                    'type' => 'checkbox',
                ]) ?>
                <?= $this->Form->hidden('lock_version', [
                    'id' => 'representation-reapply-lock-version',
                    'value' => (int)$currentRepresentation->lock_version,
                ]) ?>
            </fieldset>
            <?= $this->Form->button(__('Reapply my changes'), ['class' => 'btn btn-primary', 'type' => 'submit']) ?>
            <?= $this->Html->link(
                __('Discard my changes and use current'),
                '/language-dictionary/forms/' . $formId . '/representations/' . (int)$representation->id . '/edit',
                ['class' => 'btn btn-outline-danger ms-2'],
            ) ?>
            <?= $this->Form->end() ?>
        </section>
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
        'data-sten-key' => 'representation-form-' . (int)$representation->id,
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
        <?= $this->element('LanguageDictionary.FormRepresentations/value_field', [
            'id' => 'representation-value',
            'value' => is_string($submittedValue) ? $submittedValue : $representation->display_value,
        ]) ?>
        <?= $this->Form->control('is_preferred', [
            'id' => 'representation-is-preferred',
            'type' => 'checkbox',
        ]) ?>
        <?= $this->Form->hidden('lock_version', ['id' => 'representation-lock-version']) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Representation'), [
        'class' => 'btn btn-primary',
        'disabled' => $conflictAttributes !== [] || $plainConflict,
    ]) ?>
    <?php if (!empty($representation->form)) : ?>
        <?= $this->Html->link(
            __('Back to Form'),
            '/language-dictionary/lexical-entries/' . $representation->form->lexical_entry_id . '/forms/' . $formId . '/edit#representations',
            ['class' => 'btn btn-outline-secondary ms-2', 'data-sten-modal-cancel' => 'true'],
        ) ?>
    <?php endif; ?>
    <?php if ($plainFallbackDraft) : ?>
        <p class="mt-3 text-muted"><?= __('Unsaved changes may be lost if you leave this page.') ?></p>
    <?php endif; ?>
    <?= $this->Form->end() ?>
</div>
