<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Dictionary> $dictionaries */
$this->assign('title', __('Dictionaries'));
?>
<div class="dictionaries index content">
    <h3><?= __('Dictionaries') ?></h3>

    <div class="mb-3">
        <?= $this->Html->link(__('New Dictionary'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= __('Languages') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dictionaries as $dictionary) : ?>
                <tr>
                    <td><?= h($dictionary->id) ?></td>
                    <td><?= h($dictionary->name) ?></td>
                    <td><?= implode(', ', array_map(fn($l) => h($l->name), $dictionary->languages ?? [])) ?></td>
                    <td><?= h($dictionary->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $dictionary->id], ['class' => 'btn btn-sm btn-info']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dictionary->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $dictionary->id], [
                            'confirm' => __('Are you sure you want to delete {0}?', $dictionary->name),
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
