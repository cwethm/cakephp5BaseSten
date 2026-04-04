<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $classificationCategories
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Classification Category'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="classificationCategories index large-9 medium-8 columns content">
    <h3><?= __('Classification Categories') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('parent_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($classificationCategories as $classificationCategory): ?>
            <tr>
                <td><?= $this->Number->format($classificationCategory->id) ?></td>
                <td><?= $classificationCategory->has('parent_classification_category') ? $this->Html->link($classificationCategory->parent_classification_category->name, ['controller' => 'ClassificationCategories', 'action' => 'view', $classificationCategory->parent_classification_category->id]) : '' ?></td>
                <td><?= h($classificationCategory->name) ?></td>
                <td><?= h($classificationCategory->created) ?></td>
                <td><?= h($classificationCategory->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $classificationCategory->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $classificationCategory->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $classificationCategory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategory->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
</div>
