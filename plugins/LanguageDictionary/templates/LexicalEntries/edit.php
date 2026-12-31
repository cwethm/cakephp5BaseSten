<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
/** @var \Cake\Collection\CollectionInterface $languages */
/** @var \Cake\Collection\CollectionInterface $entryTypes */
/** @var \Cake\Collection\CollectionInterface $partsOfSpeech */
/** @var \Cake\Collection\CollectionInterface $workflowStatuses */
/** @var \Cake\Collection\CollectionInterface $visibilityStatuses */
/** @var array<string, mixed> $listUrl */
$this->assign('title', __('Edit Entry: {0}', $lexicalEntry->display_label ?: $lexicalEntry->id));
?>
<div class="lexical-entries form content">
    <h2><?= __('Edit Lexical Entry') ?></h2>

    <h3 id="identity"><?= __('Lexical Entry Identity') ?></h3>
    <?= $this->Form->create($lexicalEntry, [
        'type' => 'patch',
        'url' => '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/identity',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('language_id', ['options' => $languages, 'empty' => __('-- select language --')]) ?>
        <?= $this->Form->control('entry_type_id', ['options' => $entryTypes, 'empty' => __('-- select entry type --')]) ?>
        <?= $this->Form->control('part_of_speech_id', ['options' => $partsOfSpeech, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('workflow_status_id', ['options' => $workflowStatuses, 'empty' => __('-- select workflow status --')]) ?>
        <?= $this->Form->control('visibility_status_id', ['options' => $visibilityStatuses, 'empty' => __('-- select visibility status --')]) ?>
        <?= $this->Form->control('homograph_number', ['required' => false]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Identity'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Cancel'),
        $listUrl ?? ['action' => 'index'],
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>

    <h3 id="forms" class="mt-4"><?= __('Forms') ?></h3>
    <?php if (!empty($lexicalEntry->forms)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Representation') ?></th>
                <th><?= __('Canonical') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lexicalEntry->forms as $form) : ?>
            <tr>
                <td><?= h($form->display_representation) ?></td>
                <td><?= $form->is_canonical ? __('Yes') : __('No') ?></td>
                <td>
                    <?= $this->Html->link(
                        __('Edit Form'),
                        '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/forms/' . $form->id . '/edit',
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No forms have been added yet.') ?></p>
    <?php endif; ?>

    <h3 id="senses" class="mt-4"><?= __('Senses') ?></h3>
    <?php if (!empty($lexicalEntry->senses)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Sense') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lexicalEntry->senses as $sense) : ?>
            <tr>
                <td><?= h($sense->editorial_label ?: $sense->definition ?: 'Sense ' . $sense->id) ?></td>
                <td>
                    <?= $this->Html->link(
                        __('Edit Sense'),
                        '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/senses/' . $sense->id . '/edit',
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No senses have been added yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Add Sense'),
            '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/senses/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <h3 id="media" class="mt-4"><?= __('Media') ?></h3>
    <?php if (!empty($lexicalEntry->attachments)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Attachment ID') ?></th>
                <th><?= __('Asset ID') ?></th>
                <th><?= __('Role') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lexicalEntry->attachments as $attachment) : ?>
            <tr>
                <td><?= (int)$attachment->id ?></td>
                <td><?= h((string)$attachment->asset_id) ?></td>
                <td><?= h((string)$attachment->type) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No attachments are linked yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Add Attachment'),
            '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/attachments/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
        <?= $this->Html->link(
            __('Set Primary Media'),
            '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/media/edit',
            ['class' => 'btn btn-outline-primary ms-2'],
        ) ?>
    </p>

    <h3 id="relationships" class="mt-4"><?= __('Relationships') ?></h3>
    <?php if (!empty($lexicalEntry->lexical_entry_relations)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Target Entry ID') ?></th>
                <th><?= __('Relation Type') ?></th>
                <th><?= __('Note') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lexicalEntry->lexical_entry_relations as $relation) : ?>
            <tr>
                <td><?= (int)$relation->target_lexical_entry_id ?></td>
                <td><?= h((string)$relation->relation_type_id) ?></td>
                <td><?= h((string)$relation->note) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No relationships are defined yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Add Relationship'),
            '/language-dictionary/lexical-entries/' . $lexicalEntry->id . '/relations/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>
</div>
