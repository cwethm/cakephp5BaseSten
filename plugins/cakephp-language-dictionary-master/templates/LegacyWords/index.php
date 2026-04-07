<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $legacyWords
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Legacy Word'), ['action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?></li>
    </ul>
</nav>
<div class="legacyWords index large-9 medium-8 columns content">
    <h3><?= __('Legacy Words') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('lexical_entry_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('denotes') ?></th>
                <th scope="col"><?= $this->Paginator->sort('other_form') ?></th>
                <th scope="col"><?= $this->Paginator->sort('category') ?></th>
                <th scope="col"><?= $this->Paginator->sort('joe') ?></th>
                <th scope="col"><?= $this->Paginator->sort('old_comments') ?></th>
                <th scope="col"><?= $this->Paginator->sort('serial_number') ?></th>
                <th scope="col"><?= $this->Paginator->sort('last_date_edit') ?></th>
                <th scope="col"><?= $this->Paginator->sort('dictionary_level') ?></th>
                <th scope="col"><?= $this->Paginator->sort('sample_sentence') ?></th>
                <th scope="col"><?= $this->Paginator->sort('subject_1') ?></th>
                <th scope="col"><?= $this->Paginator->sort('user_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($legacyWords as $legacyWord): ?>
            <tr>
                <td><?= $this->Number->format($legacyWord->id) ?></td>
                <td><?= $legacyWord->has('lexical_entry') ? $this->Html->link($legacyWord->lexical_entry->name, ['controller' => 'LexicalEntries', 'action' => 'view', $legacyWord->lexical_entry->id]) : '' ?></td>
                <td><?= h($legacyWord->denotes) ?></td>
                <td><?= h($legacyWord->other_form) ?></td>
                <td><?= h($legacyWord->category) ?></td>
                <td><?= h($legacyWord->joe) ?></td>
                <td><?= h($legacyWord->old_comments) ?></td>
                <td><?= h($legacyWord->serial_number) ?></td>
                <td><?= h($legacyWord->last_date_edit) ?></td>
                <td><?= h($legacyWord->dictionary_level) ?></td>
                <td><?= h($legacyWord->sample_sentence) ?></td>
                <td><?= h($legacyWord->subject_1) ?></td>
                <td><?= $legacyWord->has('user') ? $this->Html->link($legacyWord->user->id, ['controller' => 'Users', 'action' => 'view', $legacyWord->user->id]) : '' ?></td>
                <td><?= $this->Number->format($legacyWord->created_by) ?></td>
                <td><?= $this->Number->format($legacyWord->modified_by) ?></td>
                <td><?= h($legacyWord->created) ?></td>
                <td><?= h($legacyWord->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $legacyWord->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $legacyWord->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $legacyWord->id], ['confirm' => __('Are you sure you want to delete # {0}?', $legacyWord->id)]) ?>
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
