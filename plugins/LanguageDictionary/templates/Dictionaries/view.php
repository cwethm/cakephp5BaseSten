<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Dictionary $dictionary */
$this->assign('title', h($dictionary->name));
?>
<div class="dictionaries view content">
    <h3><?= h($dictionary->name) ?></h3>

    <table class="table table-bordered">
        <tr><th><?= __('ID') ?></th><td><?= $dictionary->id ?></td></tr>
        <tr><th><?= __('Name') ?></th><td><?= h($dictionary->name) ?></td></tr>
        <tr><th><?= __('Description') ?></th><td><?= h($dictionary->description) ?></td></tr>
        <tr><th><?= __('Created') ?></th><td><?= h($dictionary->created) ?></td></tr>
        <tr><th><?= __('Modified') ?></th><td><?= h($dictionary->modified) ?></td></tr>
    </table>

    <div class="mt-3">
        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dictionary->id], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $dictionary->id], [
            'confirm' => __('Are you sure you want to delete {0}?', $dictionary->name),
            'class'   => 'btn btn-danger',
        ]) ?>
        <?= $this->Html->link(__('List Dictionaries'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php if (!empty($dictionary->languages)): ?>
    <h4 class="mt-4"><?= __('Languages') ?></h4>
    <ul>
        <?php foreach ($dictionary->languages as $language): ?>
        <li><?= $this->Html->link(h($language->name), ['controller' => 'Languages', 'action' => 'view', $language->id]) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</div>
