<?php
/**
 * @var \App\View\AppView $this
 * @var string $message
 */
?>
<div class="ld-access-failure" role="alert">
    <h1><?= h(__('Access denied')) ?></h1>
    <p><?= h($message) ?></p>
    <p><?= h(__('Nothing was saved. Use Back to return to the previous page.')) ?></p>
</div>
