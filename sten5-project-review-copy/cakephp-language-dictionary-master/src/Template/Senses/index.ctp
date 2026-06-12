<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $senses
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Sense'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Linguistic Descriptions'), ['controller' => 'LinguisticDescriptions', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Linguistic Description'), ['controller' => 'LinguisticDescriptions', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Classification Categories'), ['controller' => 'ClassificationCategories', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Classification Category'), ['controller' => 'ClassificationCategories', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="senses index large-9 medium-8 columns content">
    <h3><?= __('Senses') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lexical_entry_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('slug') ?></th>
                <th scope="col"><?= $this->Paginator->sort('entry_name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('coverimg') ?></th>
                <th scope="col"><?= $this->Paginator->sort('coversnd') ?></th>
                <th scope="col"><?= $this->Paginator->sort('reference') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($senses as $sense): ?>
            <tr>
                <td><?= $this->Number->format($sense->id) ?></td>
                <td><?= $sense->has('lexical_entry') ? $this->Html->link($sense->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $sense->lexical_entry->id]) : '' ?></td>
                <td><?= h($sense->slug) ?></td>
                <td><?= h($sense->entry_name) ?></td>
                <td><?= $this->Number->format($sense->coverimg) ?></td>
                <td><?= $this->Number->format($sense->coversnd) ?></td>
                <td><?= h($sense->reference) ?></td>
                <td><?= h($sense->created) ?></td>
                <td><?= h($sense->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $sense->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $sense->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $sense->id], ['confirm' => __('Are you sure you want to delete # {0}?', $sense->id)]) ?>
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
