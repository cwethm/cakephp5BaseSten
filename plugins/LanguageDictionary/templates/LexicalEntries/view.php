<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
/** @var array<string, mixed> $listUrl */
$this->assign('title', (string)$lexicalEntry->headword);
?>
<div class="lexical-entries view content">
    <h3><?= h($lexicalEntry->headword) ?></h3>

    <table class="table table-bordered">
        <tr><th><?= __('ID') ?></th><td><?= $lexicalEntry->id ?></td></tr>
        <tr><th><?= __('Headword') ?></th><td><?= h($lexicalEntry->headword) ?></td></tr>
        <tr><th><?= __('Language') ?></th><td><?= h($lexicalEntry->language->name ?? '') ?></td></tr>
        <tr><th><?= __('Part of Speech') ?></th><td><?= h($lexicalEntry->part_of_speech) ?></td></tr>
        <tr><th><?= __('Created') ?></th><td><?= h($lexicalEntry->created) ?></td></tr>
        <tr><th><?= __('Modified') ?></th><td><?= h($lexicalEntry->modified) ?></td></tr>
    </table>

    <div class="mt-3">
        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $lexicalEntry->id], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $lexicalEntry->id], [
            'confirm' => __('Are you sure you want to delete {0}?', (string)$lexicalEntry->headword),
            'class' => 'btn btn-danger',
        ]) ?>
        <?= $this->Html->link(
            __('List Entries'),
            $listUrl ?? ['action' => 'index'],
            ['class' => 'btn btn-outline-secondary'],
        ) ?>
    </div>

    <?php if (!empty($lexicalEntry->senses)) : ?>
    <h4 class="mt-4"><?= __('Senses') ?></h4>
    <ol>
        <?php foreach ($lexicalEntry->senses as $sense) : ?>
        <li><?= h($sense->definition) ?></li>
        <?php endforeach; ?>
    </ol>
    <?php endif; ?>

    <?php if (!empty($lexicalEntry->forms)) : ?>
    <h4 class="mt-4"><?= __('Forms') ?></h4>
    <ul>
        <?php foreach ($lexicalEntry->forms as $form) : ?>
        <li><?= h($form->display_representation) ?> <small class="text-muted"><?= h($form->form_type) ?></small></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <?php if (!empty($lexicalEntry->attachments)): ?>
    <h4 class="mt-4"><?= __('Media Attachments') ?></h4>
    <ul>
        <?php foreach ($lexicalEntry->attachments as $attachment): ?>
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
