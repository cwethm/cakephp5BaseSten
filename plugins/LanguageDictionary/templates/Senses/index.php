<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Sense> $senses */
$this->assign('title', __('Senses'));
?>
<div class="senses index content">
    <h3><?= __('Senses') ?></h3>

    <div class="mb-3">
        <?= $this->Html->link(__('New Sense'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= __('Lexical Entry') ?></th>
                    <th><?= __('Definition') ?></th>
                    <th><?= $this->Paginator->sort('order', __('Order')) ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($senses as $sense) : ?>
                <tr>
                    <td><?= h($sense->id) ?></td>
                    <td><?= h($sense->lexical_entry->headword ?? '') ?></td>
                    <td><?= h($sense->definition) ?></td>
                    <td><?= h($sense->order) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $sense->id], ['class' => 'btn btn-sm btn-info']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $sense->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $sense->id], [
                            'confirm' => __('Are you sure you want to delete this sense?'),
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
    </div>
</div>
