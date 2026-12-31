<?php
/**
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $reloadUrl
 */
?>
<div class="ld-integrity-failure" role="alert">
    <h1><?= h(__('This form could not be saved')) ?></h1>
    <p><?= h($message) ?></p>
    <p>
        <?= $this->Html->link(__('Reload form'), $reloadUrl) ?>
    </p>
    <p><?= h(__('Nothing was saved. Use Back to return to your unsaved changes.')) ?></p>
</div>
