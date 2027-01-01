<?php
/**
 * UX-S02 helper canary: the representation value control composed from DynamicFormHelper bare controls.
 * Validation messages keep the FormHelper error template; only the IDs are instance-specific.
 *
 * @var \App\View\AppView $this
 * @var string $id Instance-specific control ID.
 * @var mixed $value Value to display (the exact submitted draft on redisplay).
 */
/** @var \LemonTools\View\Helper\DynamicFormHelper $dynamicForm */
$dynamicForm = $this->loadHelper('LemonTools.DynamicForm');

$helpId = $id . '-help';
$errorId = $id . '-error';
$hasError = $this->Form->isFieldError('value');
$errorHtml = '';
if ($hasError) {
    $messages = array_map('h', array_values($this->Form->context()->error('value')));
    $errorContent = (string)($messages[0] ?? '');
    if (count($messages) > 1) {
        $items = array_map(
            fn(string $message): string => $this->Form->formatTemplate('errorItem', ['text' => $message]),
            $messages,
        );
        $errorContent = $this->Form->formatTemplate('errorList', ['content' => implode('', $items)]);
    }
    $errorHtml = $this->Form->formatTemplate('error', ['id' => $errorId, 'content' => $errorContent]);
}
$maxLength = $this->Form->context()->getMaxLength('value');

// Secured by name like FormHelper's own text input, so the value stays editable but cannot be dropped.
$this->Form->getFormProtector()?->addField('value');
?>
<div class="mb-3 form-group text<?= $hasError ? ' is-invalid' : '' ?>">
    <?= $dynamicForm->labelFor('value', __('Value'), ['for' => $id]) ?>
    <?= $dynamicForm->textControl('value', $value, [
        'id' => $id,
        'class' => $hasError ? 'form-control is-invalid' : 'form-control',
        'aria-describedby' => $hasError ? $errorId . ' ' . $helpId : $helpId,
        'aria-invalid' => $hasError,
        'maxlength' => $maxLength === null ? null : min($maxLength, 100000),
    ]) ?>
    <?= $errorHtml ?>
    <div id="<?= h($helpId) ?>" class="form-text">
        <?= __('Type the value exactly as written, including any special characters.') ?>
    </div>
</div>
