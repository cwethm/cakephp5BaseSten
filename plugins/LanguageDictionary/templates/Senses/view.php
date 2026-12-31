<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
$this->assign('title', __('Sense #{0}', $sense->id));
?>
<div class="senses view content">
    <h3><?= __('Sense') ?></h3>
    <table class="table table-bordered">
        <tr><th><?= __('ID') ?></th><td><?= $sense->id ?></td></tr>
        <tr><th><?= __('Lexical Entry') ?></th><td><?= h($sense->lexical_entry->headword ?? '') ?></td></tr>
        <tr><th><?= __('Definition') ?></th><td><?= h($sense->definition) ?></td></tr>
        <tr><th><?= __('Order') ?></th><td><?= h($sense->order) ?></td></tr>
        <tr><th><?= __('Created') ?></th><td><?= h($sense->created) ?></td></tr>
        <tr><th><?= __('Modified') ?></th><td><?= h($sense->modified) ?></td></tr>
    </table>
    <div class="mt-3">
        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $sense->id], ['class' => 'btn btn-secondary']) ?>
        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $sense->id], ['confirm' => __('Delete this sense?'), 'class' => 'btn btn-danger']) ?>
        <?= $this->Html->link(__('List Senses'), ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>
