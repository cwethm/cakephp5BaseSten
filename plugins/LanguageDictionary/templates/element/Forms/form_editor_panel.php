<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
/** @var int $entryId */
/** @var array<int|string, string> $formRoles */
$lockErrors = $form->getError('lock_version');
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
<div
    id="form-<?= (int)$form->id ?>-editor"
    class="form-editor-panel"
    data-sten-component="form-editor"
>
    <?php if ($lockMessage !== '') : ?>
        <div id="form-conflict-summary" class="alert alert-warning" role="alert">
            <?= h($lockMessage) ?>
        </div>
    <?php endif; ?>

    <?= $this->Form->create($form, [
        'id' => 'form-editor-form-' . (int)$form->id,
        'type' => 'patch',
        'url' => '/language-dictionary/lexical-entries/' . $entryId . '/forms/' . $form->id,
        'data-sten-component' => 'ajax-form',
        'data-sten-key' => 'form-editor',
        'data-sten-response-mode' => 'fragment',
        'data-sten-refresh-target' => '#form-' . (int)$form->id . '-editor',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('form_role_id', [
            'id' => 'form-role-id',
            'options' => $formRoles,
            'empty' => __('-- none --'),
            'required' => false,
        ]) ?>
        <?= $this->Form->control('is_canonical', [
            'id' => 'form-is-canonical',
            'type' => 'checkbox',
        ]) ?>
        <?= $this->Form->control('order_index', [
            'id' => 'form-order-index',
            'required' => false,
        ]) ?>
        <?= $this->Form->hidden('lock_version', ['id' => 'form-lock-version']) ?>
    </fieldset>
    <?= $this->Form->button(__('Save Form'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Entry'),
        '/language-dictionary/lexical-entries/' . $entryId . '/edit#forms',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>
</div>
