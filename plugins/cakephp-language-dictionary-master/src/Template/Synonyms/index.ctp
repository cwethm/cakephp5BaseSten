<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $synonyms
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Synonym'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="synonyms index large-9 medium-8 columns content">
    <h3><?= __('Synonyms') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('slug') ?></th>
                <th scope="col"><?= $this->Paginator->sort('dictionary_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('language_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('approved') ?></th>
                <th scope="col"><?= $this->Paginator->sort('initial_primary') ?></th>
                <th scope="col"><?= $this->Paginator->sort('word_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('synonym') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($synonyms as $synonym): ?>
            <tr>
                <td><?= $this->Number->format($synonym->id) ?></td>
                <td><?= h($synonym->slug) ?></td>
                <td><?= $synonym->has('dictionary') ? $this->Html->link($synonym->dictionary->name, ['controller' => 'Dictionaries', 'action' => 'view', $synonym->dictionary->id]) : '' ?></td>
                <td><?= $synonym->has('language') ? $this->Html->link($synonym->language->name, ['controller' => 'Languages', 'action' => 'view', $synonym->language->id]) : '' ?></td>
                <td><?= h($synonym->approved) ?></td>
                <td><?= h($synonym->initial_primary) ?></td>
                <td><?= $synonym->has('word') ? $this->Html->link($synonym->word->id, ['controller' => 'Words', 'action' => 'view', $synonym->word->id]) : '' ?></td>
                <td><?= h($synonym->synonym) ?></td>
                <td><?= $this->Number->format($synonym->created_by) ?></td>
                <td><?= $this->Number->format($synonym->modified_by) ?></td>
                <td><?= h($synonym->created) ?></td>
                <td><?= h($synonym->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $synonym->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $synonym->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $synonym->id], ['confirm' => __('Are you sure you want to delete # {0}?', $synonym->id)]) ?>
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
