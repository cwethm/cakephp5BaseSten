<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $classificationCategoriesSenses
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Classification Categories Sense'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Senses'), ['controller' => 'Senses', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Sense'), ['controller' => 'Senses', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="classificationCategoriesSenses index large-9 medium-8 columns content">
    <h3><?= __('Classification Categories Senses') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('sense_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('classification_category_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($classificationCategoriesSenses as $classificationCategoriesSense): ?>
            <tr>
                <td><?= $this->Number->format($classificationCategoriesSense->id) ?></td>
                <td><?= $classificationCategoriesSense->has('sense') ? $this->Html->link($classificationCategoriesSense->sense->id, ['controller' => 'Senses', 'action' => 'view', $classificationCategoriesSense->sense->id]) : '' ?></td>
                <td><?= $classificationCategoriesSense->has('classification_category') ? $this->Html->link($classificationCategoriesSense->classification_category->name, ['controller' => 'ClassificationCategories', 'action' => 'view', $classificationCategoriesSense->classification_category->id]) : '' ?></td>
                <td><?= h($classificationCategoriesSense->created) ?></td>
                <td><?= h($classificationCategoriesSense->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $classificationCategoriesSense->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $classificationCategoriesSense->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $classificationCategoriesSense->id], ['confirm' => __('Are you sure you want to delete # {0}?', $classificationCategoriesSense->id)]) ?>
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
