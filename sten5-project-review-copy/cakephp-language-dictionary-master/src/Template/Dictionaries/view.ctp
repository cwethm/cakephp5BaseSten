<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionary
 */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Dictionary'), ['action' => 'edit', $dictionary->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Dictionary'), ['action' => 'delete', $dictionary->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dictionary->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Dictionaries'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Dictionary'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Buwords'), ['controller' => 'Buwords', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Buword'), ['controller' => 'Buwords', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Synonyms'), ['controller' => 'Synonyms', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Synonym'), ['controller' => 'Synonyms', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Words'), ['controller' => 'Words', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Word'), ['controller' => 'Words', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="dictionaries view large-9 medium-8 columns content">
    <h3><?= h($dictionary->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $dictionary->has('user') ? $this->Html->link($dictionary->user->id, ['controller' => 'Users', 'action' => 'view', $dictionary->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($dictionary->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($dictionary->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($dictionary->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tag Count') ?></th>
            <td><?= $this->Number->format($dictionary->tag_count) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($dictionary->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($dictionary->modified) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Description') ?></h4>
        <?= $this->Text->autoParagraph(h($dictionary->description)); ?>
    </div>
    <div class="related">
        <h4><?= __('Related Languages') ?></h4>
        <?php if (!empty($dictionary->languages)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Abbreviation') ?></th>
                <th scope="col"><?= __('Letters') ?></th>
                <th scope="col"><?= __('Keyboard Characters') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($dictionary->languages as $languages): ?>
            <tr>
                <td><?= h($languages->id) ?></td>
                <td><?= h($languages->name) ?></td>
                <td><?= h($languages->abbreviation) ?></td>
                <td><?= h($languages->letters) ?></td>
                <td><?= h($languages->keyboard_characters) ?></td>
                <td><?= h($languages->created) ?></td>
                <td><?= h($languages->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Languages', 'action' => 'view', $languages->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Languages', 'action' => 'edit', $languages->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Languages', 'action' => 'delete', $languages->id], ['confirm' => __('Are you sure you want to delete # {0}?', $languages->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Lexical Entries') ?></h4>
        <?php if (!empty($dictionary->lexical_entries)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Entry Type') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Translated') ?></th>
                <th scope="col"><?= __('Part Of Speech') ?></th>
                <th scope="col"><?= __('Language Id') ?></th>
                <th scope="col"><?= __('Coverimg') ?></th>
                <th scope="col"><?= __('Coversound') ?></th>
                <th scope="col"><?= __('Tag Count') ?></th>
                <th scope="col"><?= __('Trashed') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($dictionary->lexical_entries as $lexicalEntries): ?>
            <tr>
                <td><?= h($lexicalEntries->id) ?></td>
                <td><?= h($lexicalEntries->slug) ?></td>
                <td><?= h($lexicalEntries->entry_type) ?></td>
                <td><?= h($lexicalEntries->name) ?></td>
                <td><?= h($lexicalEntries->translated) ?></td>
                <td><?= h($lexicalEntries->part_of_speech) ?></td>
                <td><?= h($lexicalEntries->language_id) ?></td>
                <td><?= h($lexicalEntries->coverimg) ?></td>
                <td><?= h($lexicalEntries->coversound) ?></td>
                <td><?= h($lexicalEntries->tag_count) ?></td>
                <td><?= h($lexicalEntries->trashed) ?></td>
                <td><?= h($lexicalEntries->user_id) ?></td>
                <td><?= h($lexicalEntries->created_by) ?></td>
                <td><?= h($lexicalEntries->modified_by) ?></td>
                <td><?= h($lexicalEntries->created) ?></td>
                <td><?= h($lexicalEntries->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'LexicalEntries', 'action' => 'view', $lexicalEntries->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'LexicalEntries', 'action' => 'edit', $lexicalEntries->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'LexicalEntries', 'action' => 'delete', $lexicalEntries->id], ['confirm' => __('Are you sure you want to delete # {0}?', $lexicalEntries->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Buwords') ?></h4>
        <?php if (!empty($dictionary->buwords)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Dictionary Id') ?></th>
                <th scope="col"><?= __('Published') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Tag Count') ?></th>
                <th scope="col"><?= __('Soft Delete') ?></th>
                <th scope="col"><?= __('Canonical Form') ?></th>
                <th scope="col"><?= __('Translateable As') ?></th>
                <th scope="col"><?= __('Denotes') ?></th>
                <th scope="col"><?= __('Other Form') ?></th>
                <th scope="col"><?= __('Partofspeech') ?></th>
                <th scope="col"><?= __('Category') ?></th>
                <th scope="col"><?= __('Joe') ?></th>
                <th scope="col"><?= __('Old Comments') ?></th>
                <th scope="col"><?= __('Serial Number') ?></th>
                <th scope="col"><?= __('Last Date Edit') ?></th>
                <th scope="col"><?= __('Dictionary Level') ?></th>
                <th scope="col"><?= __('Sample Sentence') ?></th>
                <th scope="col"><?= __('Subject 1') ?></th>
                <th scope="col"><?= __('Coverimg') ?></th>
                <th scope="col"><?= __('Coversound') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($dictionary->buwords as $buwords): ?>
            <tr>
                <td><?= h($buwords->id) ?></td>
                <td><?= h($buwords->dictionary_id) ?></td>
                <td><?= h($buwords->published) ?></td>
                <td><?= h($buwords->slug) ?></td>
                <td><?= h($buwords->tag_count) ?></td>
                <td><?= h($buwords->soft_delete) ?></td>
                <td><?= h($buwords->canonical_form) ?></td>
                <td><?= h($buwords->translateable_as) ?></td>
                <td><?= h($buwords->denotes) ?></td>
                <td><?= h($buwords->other_form) ?></td>
                <td><?= h($buwords->partofspeech) ?></td>
                <td><?= h($buwords->category) ?></td>
                <td><?= h($buwords->joe) ?></td>
                <td><?= h($buwords->old_comments) ?></td>
                <td><?= h($buwords->serial_number) ?></td>
                <td><?= h($buwords->last_date_edit) ?></td>
                <td><?= h($buwords->dictionary_level) ?></td>
                <td><?= h($buwords->sample_sentence) ?></td>
                <td><?= h($buwords->subject_1) ?></td>
                <td><?= h($buwords->coverimg) ?></td>
                <td><?= h($buwords->coversound) ?></td>
                <td><?= h($buwords->user_id) ?></td>
                <td><?= h($buwords->created_by) ?></td>
                <td><?= h($buwords->modified_by) ?></td>
                <td><?= h($buwords->created) ?></td>
                <td><?= h($buwords->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Buwords', 'action' => 'view', $buwords->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Buwords', 'action' => 'edit', $buwords->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Buwords', 'action' => 'delete', $buwords->id], ['confirm' => __('Are you sure you want to delete # {0}?', $buwords->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Synonyms') ?></h4>
        <?php if (!empty($dictionary->synonyms)): ?>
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
            <?php foreach ($dictionary->synonyms as $synonyms): ?>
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
    <div class="related">
        <h4><?= __('Related Words') ?></h4>
        <?php if (!empty($dictionary->words)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Dictionary Id') ?></th>
                <th scope="col"><?= __('Published') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Tag Count') ?></th>
                <th scope="col"><?= __('Soft Delete') ?></th>
                <th scope="col"><?= __('Canonical Form') ?></th>
                <th scope="col"><?= __('Translateable As') ?></th>
                <th scope="col"><?= __('Denotes') ?></th>
                <th scope="col"><?= __('Other Form') ?></th>
                <th scope="col"><?= __('Partofspeech') ?></th>
                <th scope="col"><?= __('Category') ?></th>
                <th scope="col"><?= __('Joe') ?></th>
                <th scope="col"><?= __('Old Comments') ?></th>
                <th scope="col"><?= __('Serial Number') ?></th>
                <th scope="col"><?= __('Last Date Edit') ?></th>
                <th scope="col"><?= __('Dictionary Level') ?></th>
                <th scope="col"><?= __('Sample Sentence') ?></th>
                <th scope="col"><?= __('Subject 1') ?></th>
                <th scope="col"><?= __('Coverimg') ?></th>
                <th scope="col"><?= __('Coversound') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Created By') ?></th>
                <th scope="col"><?= __('Modified By') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($dictionary->words as $words): ?>
            <tr>
                <td><?= h($words->id) ?></td>
                <td><?= h($words->dictionary_id) ?></td>
                <td><?= h($words->published) ?></td>
                <td><?= h($words->slug) ?></td>
                <td><?= h($words->tag_count) ?></td>
                <td><?= h($words->soft_delete) ?></td>
                <td><?= h($words->canonical_form) ?></td>
                <td><?= h($words->translateable_as) ?></td>
                <td><?= h($words->denotes) ?></td>
                <td><?= h($words->other_form) ?></td>
                <td><?= h($words->partofspeech) ?></td>
                <td><?= h($words->category) ?></td>
                <td><?= h($words->joe) ?></td>
                <td><?= h($words->old_comments) ?></td>
                <td><?= h($words->serial_number) ?></td>
                <td><?= h($words->last_date_edit) ?></td>
                <td><?= h($words->dictionary_level) ?></td>
                <td><?= h($words->sample_sentence) ?></td>
                <td><?= h($words->subject_1) ?></td>
                <td><?= h($words->coverimg) ?></td>
                <td><?= h($words->coversound) ?></td>
                <td><?= h($words->user_id) ?></td>
                <td><?= h($words->created_by) ?></td>
                <td><?= h($words->modified_by) ?></td>
                <td><?= h($words->created) ?></td>
                <td><?= h($words->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Words', 'action' => 'view', $words->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Words', 'action' => 'edit', $words->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Words', 'action' => 'delete', $words->id], ['confirm' => __('Are you sure you want to delete # {0}?', $words->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
