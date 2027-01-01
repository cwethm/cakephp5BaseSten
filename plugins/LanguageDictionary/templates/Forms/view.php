<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
$this->assign('title', $form->written_rep);
?>
<div class="forms view content">
    <h3><?= h($form->written_rep) ?></h3>
    <table class="table table-bordered">
        <tr><th><?= __('ID') ?></th><td><?= $form->id ?></td></tr>
        <tr><th><?= __('Written Rep') ?></th><td><?= h($form->written_rep) ?></td></tr>
        <tr><th><?= __('Form Type') ?></th><td><?= h($form->form_type) ?></td></tr>
        <tr><th><?= __('Lexical Entry') ?></th><td><?= h($form->lexical_entry->headword ?? '') ?></td></tr>
        <tr><th><?= __('Language') ?></th><td><?= h($form->language->name ?? '') ?></td></tr>
        <tr><th><?= __('Created') ?></th><td><?= h($form->created) ?></td></tr>
        <tr><th><?= __('Modified') ?></th><td><?= h($form->modified) ?></td></tr>
    </table>
    <div class="mt-3">
        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $form->id], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $form->id], ['confirm' => __('Delete this form?'), 'class' => 'btn btn-danger']) ?>
        <?= $this->Html->link(__('List Forms'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php if (!empty($form->attachments)): ?>
    <h4 class="mt-4"><?= __('Media Attachments') ?></h4>
    <ul>
        <?php foreach ($form->attachments as $attachment): ?>
        <li>
            <?= h($attachment->asset->name ?? __('Asset #{0}', $attachment->asset_id)) ?>
            <?php if (!empty($attachment->type)): ?>
                <small class="text-muted">(<?= h($attachment->type) ?>)</small>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</div>
