<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $dictionariesLanguages
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Dictionaries Language'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="dictionariesLanguages index large-9 medium-8 columns content">
    <h3><?= __('Dictionaries Languages') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('dictionary_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('language_id') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dictionariesLanguages as $dictionariesLanguage): ?>
            <tr>
                <td><?= $this->Number->format($dictionariesLanguage->id) ?></td>
                <td><?= $dictionariesLanguage->has('dictionary') ? $this->Html->link($dictionariesLanguage->dictionary->name, ['controller' => 'Dictionaries', 'action' => 'view', $dictionariesLanguage->dictionary->id]) : '' ?></td>
                <td><?= $dictionariesLanguage->has('language') ? $this->Html->link($dictionariesLanguage->language->name, ['controller' => 'Languages', 'action' => 'view', $dictionariesLanguage->language->id]) : '' ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $dictionariesLanguage->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dictionariesLanguage->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $dictionariesLanguage->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dictionariesLanguage->id)]) ?>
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
