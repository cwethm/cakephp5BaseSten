<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Language> $languages */
$this->assign('title', __('Languages'));
?>
<div class="languages index content">
    <h3><?= __('Languages') ?></h3>

    <div class="mb-3">
        <?= $this->Html->link(__('New Language'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('native_name', __('Native Name')) ?></th>
                    <th><?= $this->Paginator->sort('bcp47_tag', __('BCP 47')) ?></th>
                    <th><?= $this->Paginator->sort('iso_639_3', __('ISO 639-3')) ?></th>
                    <th><?= $this->Paginator->sort('direction', __('Direction')) ?></th>
                    <th><?= $this->Paginator->sort('is_active', __('Active')) ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($languages as $language) : ?>
                <tr>
                    <td><?= h($language->id) ?></td>
                    <td><?= h($language->name) ?></td>
                    <td><?= h($language->native_name) ?></td>
                    <td><?= h($language->bcp47_tag) ?></td>
                    <td><?= h($language->iso_639_3) ?></td>
                    <td><?= h($language->direction) ?></td>
                    <td><?= $language->is_active ? __('Yes') : __('No') ?></td>
                    <td><?= h($language->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $language->id], ['class' => 'btn btn-sm btn-info']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $language->id], ['class' => 'btn btn-sm btn-secondary']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $language->id], [
                            'confirm' => __('Are you sure you want to delete {0}?', $language->name),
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
