<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\LexicalEntry> $lexicalEntries */
$this->assign('title', __('Lexical Entries'));
?>
<div class="lexical-entries index content">
    <h3><?= __('Lexical Entries') ?></h3>

    <div class="mb-3">
        <?= $this->Html->link(__('New Lexical Entry'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name', __('Headword')) ?></th>
                    <th><?= __('Language') ?></th>
                    <th><?= $this->Paginator->sort('part_of_speech', __('Part of Speech')) ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lexicalEntries as $entry) : ?>
                <tr>
                    <td><?= h($entry->id) ?></td>
                    <td><?= h($entry->name) ?></td>
                    <td><?= h($entry->language->name ?? '') ?></td>
                    <td><?= h($entry->part_of_speech) ?></td>
                    <td><?= h($entry->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $entry->id], ['class' => 'btn btn-sm btn-info']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $entry->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $entry->id], [
                            'confirm' => __('Are you sure you want to delete {0}?', $entry->name),
                            'class' => 'btn btn-sm btn-danger',
                        ]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
