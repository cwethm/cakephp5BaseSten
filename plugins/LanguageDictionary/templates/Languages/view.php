<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Language $language */
$this->assign('title', $language->name);
?>
<div class="languages view content">
    <h3><?= h($language->name) ?></h3>

    <table class="table table-bordered">
        <tr><th><?= __('ID') ?></th><td><?= $language->id ?></td></tr>
        <tr><th><?= __('Name') ?></th><td><?= h($language->name) ?></td></tr>
        <tr><th><?= __('Native Name') ?></th><td><?= h($language->native_name) ?></td></tr>
        <tr><th><?= __('BCP 47 Tag') ?></th><td><?= h($language->bcp47_tag) ?></td></tr>
        <tr><th><?= __('ISO 639-3') ?></th><td><?= h($language->iso_639_3) ?></td></tr>
        <tr><th><?= __('Direction') ?></th><td><?= h($language->direction) ?></td></tr>
        <tr><th><?= __('Active') ?></th><td><?= $language->is_active ? __('Yes') : __('No') ?></td></tr>
        <tr><th><?= __('Created') ?></th><td><?= h($language->created) ?></td></tr>
        <tr><th><?= __('Modified') ?></th><td><?= h($language->modified) ?></td></tr>
    </table>

    <div class="mt-3">
        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $language->id], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $language->id], [
            'confirm' => __('Are you sure you want to delete {0}?', $language->name),
            'class' => 'btn btn-danger',
        ]) ?>
        <?= $this->Html->link(__('List Languages'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php if (!empty($language->lexical_entries)) : ?>
    <h4 class="mt-4"><?= __('Lexical Entries') ?></h4>
    <ul>
        <?php foreach ($language->lexical_entries as $entry) : ?>
        <li><?= $this->Html->link(h($entry->headword ?? ''), ['controller' => 'LexicalEntries', 'action' => 'view', $entry->id]) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</div>
