<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $word
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Word'), ['action' => 'edit', $word->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Word'), ['action' => 'delete', $word->id], ['confirm' => __('Are you sure you want to delete # {0}?', $word->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Words'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Word'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Flex Fields'), ['controller' => 'FlexFields', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Flex Field'), ['controller' => 'FlexFields', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Synonyms'), ['controller' => 'Synonyms', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Synonym'), ['controller' => 'Synonyms', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Team Task Items'), ['controller' => 'TeamTaskItems', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Team Task Item'), ['controller' => 'TeamTaskItems', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="words view large-9 medium-8 columns content">
    <h3><?= h($word->id) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Dictionary') ?></th>
            <td><?= $word->has('dictionary') ? $this->Html->link($word->dictionary->name, ['controller' => 'Dictionaries', 'action' => 'view', $word->dictionary->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($word->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Canonical Form') ?></th>
            <td><?= h($word->canonical_form) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Translateable As') ?></th>
            <td><?= h($word->translateable_as) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Denotes') ?></th>
            <td><?= h($word->denotes) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Other Form') ?></th>
            <td><?= h($word->other_form) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Partofspeech') ?></th>
            <td><?= h($word->partofspeech) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Category') ?></th>
            <td><?= h($word->category) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Joe') ?></th>
            <td><?= h($word->joe) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Old Comments') ?></th>
            <td><?= h($word->old_comments) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Serial Number') ?></th>
            <td><?= h($word->serial_number) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Last Date Edit') ?></th>
            <td><?= h($word->last_date_edit) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Dictionary Level') ?></th>
            <td><?= h($word->dictionary_level) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Sample Sentence') ?></th>
            <td><?= h($word->sample_sentence) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Subject 1') ?></th>
            <td><?= h($word->subject_1) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $word->has('user') ? $this->Html->link($word->user->id, ['controller' => 'Users', 'action' => 'view', $word->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($word->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tag Count') ?></th>
            <td><?= $this->Number->format($word->tag_count) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Coverimg') ?></th>
            <td><?= $this->Number->format($word->coverimg) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Coversound') ?></th>
            <td><?= $this->Number->format($word->coversound) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created By') ?></th>
            <td><?= $this->Number->format($word->created_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified By') ?></th>
            <td><?= $this->Number->format($word->modified_by) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($word->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($word->modified) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Published') ?></th>
            <td><?= $word->published ? __('Yes') : __('No'); ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Soft Delete') ?></th>
            <td><?= $word->soft_delete ? __('Yes') : __('No'); ?></td>
        </tr>
    </table>
    <div class="related">
        <h4><?= __('Related Team Task Items') ?></h4>
        <?php if (!empty($word->team_task_items)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Team Project Id') ?></th>
                <th scope="col"><?= __('Parent Id') ?></th>
                <th scope="col"><?= __('Lft') ?></th>
                <th scope="col"><?= __('Rght') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Order Sequence') ?></th>
                <th scope="col"><?= __('Tag Count') ?></th>
                <th scope="col"><?= __('Type') ?></th>
                <th scope="col"><?= __('Priority') ?></th>
                <th scope="col"><?= __('Title') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Due Date') ?></th>
                <th scope="col"><?= __('Start Date') ?></th>
                <th scope="col"><?= __('End Date') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Trashed') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($word->team_task_items as $teamTaskItems): ?>
            <tr>
                <td><?= h($teamTaskItems->id) ?></td>
                <td><?= h($teamTaskItems->team_project_id) ?></td>
                <td><?= h($teamTaskItems->parent_id) ?></td>
                <td><?= h($teamTaskItems->lft) ?></td>
                <td><?= h($teamTaskItems->rght) ?></td>
                <td><?= h($teamTaskItems->slug) ?></td>
                <td><?= h($teamTaskItems->order_sequence) ?></td>
                <td><?= h($teamTaskItems->tag_count) ?></td>
                <td><?= h($teamTaskItems->type) ?></td>
                <td><?= h($teamTaskItems->priority) ?></td>
                <td><?= h($teamTaskItems->title) ?></td>
                <td><?= h($teamTaskItems->description) ?></td>
                <td><?= h($teamTaskItems->due_date) ?></td>
                <td><?= h($teamTaskItems->start_date) ?></td>
                <td><?= h($teamTaskItems->end_date) ?></td>
                <td><?= h($teamTaskItems->created_by) ?></td>
                <td><?= h($teamTaskItems->modified_by) ?></td>
                <td><?= h($teamTaskItems->user_id) ?></td>
                <td><?= h($teamTaskItems->trashed) ?></td>
                <td><?= h($teamTaskItems->created) ?></td>
                <td><?= h($teamTaskItems->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'TeamTaskItems', 'action' => 'view', $teamTaskItems->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'TeamTaskItems', 'action' => 'edit', $teamTaskItems->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'TeamTaskItems', 'action' => 'delete', $teamTaskItems->id], ['confirm' => __('Are you sure you want to delete # {0}?', $teamTaskItems->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Flex Fields') ?></h4>
        <?php if (!empty($word->flex_fields)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Word Id') ?></th>
                <th scope="col"><?= __('Flex Key') ?></th>
                <th scope="col"><?= __('Flex Value') ?></th>
                <th scope="col"><?= __('Second Value') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Active') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($word->flex_fields as $flexFields): ?>
            <tr>
                <td><?= h($flexFields->id) ?></td>
                <td><?= h($flexFields->slug) ?></td>
                <td><?= h($flexFields->word_id) ?></td>
                <td><?= h($flexFields->flex_key) ?></td>
                <td><?= h($flexFields->flex_value) ?></td>
                <td><?= h($flexFields->second_value) ?></td>
                <td><?= h($flexFields->user_id) ?></td>
                <td><?= h($flexFields->active) ?></td>
                <td><?= h($flexFields->created) ?></td>
                <td><?= h($flexFields->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'FlexFields', 'action' => 'view', $flexFields->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'FlexFields', 'action' => 'edit', $flexFields->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'FlexFields', 'action' => 'delete', $flexFields->id], ['confirm' => __('Are you sure you want to delete # {0}?', $flexFields->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Synonyms') ?></h4>
        <?php if (!empty($word->synonyms)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Dictionary Id') ?></th>
                <th scope="col"><?= __('Language Id') ?></th>
                <th scope="col"><?= __('Approved') ?></th>
                <th scope="col"><?= __('Initial Primary') ?></th>
                <th scope="col"><?= __('Word Id') ?></th>
                <th scope="col"><?= __('Synonym') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($word->synonyms as $synonyms): ?>
            <tr>
                <td><?= h($synonyms->id) ?></td>
                <td><?= h($synonyms->slug) ?></td>
                <td><?= h($synonyms->dictionary_id) ?></td>
                <td><?= h($synonyms->language_id) ?></td>
                <td><?= h($synonyms->approved) ?></td>
                <td><?= h($synonyms->initial_primary) ?></td>
                <td><?= h($synonyms->word_id) ?></td>
                <td><?= h($synonyms->synonym) ?></td>
                <td><?= h($synonyms->created_by) ?></td>
                <td><?= h($synonyms->modified_by) ?></td>
                <td><?= h($synonyms->created) ?></td>
                <td><?= h($synonyms->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Synonyms', 'action' => 'view', $synonyms->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Synonyms', 'action' => 'edit', $synonyms->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Synonyms', 'action' => 'delete', $synonyms->id], ['confirm' => __('Are you sure you want to delete # {0}?', $synonyms->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
