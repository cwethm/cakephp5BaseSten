<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Form> $forms */
$this->assign('title', __('Forms'));
?>
<div class="forms index content">
    <h3><?= __('Forms') ?></h3>

    <div class="mb-3">
        <?= $this->Html->link(__('New Form'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= __('Lexical Entry') ?></th>
                    <th><?= $this->Paginator->sort('written_rep', __('Written Rep')) ?></th>
                    <th><?= $this->Paginator->sort('form_type', __('Form Type')) ?></th>
                    <th><?= __('Language') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($forms as $form) : ?>
                <tr>
                    <td><?= h($form->id) ?></td>
                    <td><?= h($form->lexical_entry->headword ?? '') ?></td>
                    <td><?= h($form->written_rep) ?></td>
                    <td><?= h($form->form_type) ?></td>
                    <td><?= h($form->language->name ?? '') ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $form->id], ['class' => 'btn btn-sm btn-info']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $form->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $form->id], [
                            'confirm' => __('Delete this form?'),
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
