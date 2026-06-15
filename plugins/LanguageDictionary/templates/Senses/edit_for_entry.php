<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Sense $sense */
/** @var int $entryId */
/** @var \Cake\Collection\CollectionInterface|array $workflowStatuses */
/** @var \Cake\Collection\CollectionInterface|array $visibilityStatuses */
$this->assign('title', __('Edit Sense #{0}', $sense->id));
?>
<div class="senses form content">
    <h2><?= __('Edit Sense') ?></h2>

    <?= $this->Form->create($sense, [
        'type' => 'patch',
        'url' => '/language-dictionary/lexical-entries/' . $entryId . '/senses/' . $sense->id,
    ]) ?>
    <fieldset>
        <?= $this->Form->control('sense_order', ['required' => false]) ?>
        <?= $this->Form->control('workflow_status_id', ['options' => $workflowStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('visibility_status_id', ['options' => $visibilityStatuses, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('editorial_label', ['required' => false]) ?>
        <?= $this->Form->control('editorial_note', ['type' => 'textarea', 'required' => false]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Sense'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Entry'),
        '/language-dictionary/lexical-entries/' . $entryId . '/edit#senses',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>

    <h3 id="definitions" class="mt-4"><?= __('Definitions') ?></h3>
    <?php if (!empty($sense->sense_definitions)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Text') ?></th>
                <th><?= __('Preferred') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sense->sense_definitions as $definition) : ?>
            <tr>
                <td><?= h($definition->display_text) ?></td>
                <td><?= $definition->is_preferred ? __('Yes') : __('No') ?></td>
                <td>
                    <?= $this->Html->link(
                        __('Edit Definition'),
                        '/language-dictionary/senses/' . $sense->id . '/definitions/' . $definition->id . '/edit',
                    ) ?>
                    <?= $this->Form->postLink(
                        __('Delete'),
                        '/language-dictionary/senses/' . $sense->id . '/definitions/' . $definition->id,
                        ['confirm' => __('Delete this definition?')],
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No definitions have been added yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Add Definition'),
            '/language-dictionary/senses/' . $sense->id . '/definitions/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <h3 id="categories" class="mt-4"><?= __('Categories') ?></h3>
    <?php if (!empty($sense->classification_categories)) : ?>
    <ul>
        <?php foreach ($sense->classification_categories as $category) : ?>
        <li><?= h($category->name) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php else : ?>
    <p><?= __('No categories assigned.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Edit Categories'),
            '/language-dictionary/senses/' . $sense->id . '/categories/edit',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <h3 id="examples" class="mt-4"><?= __('Usage Examples') ?></h3>
    <?php if (!empty($sense->usage_examples)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Text') ?></th>
                <th><?= __('Translation') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sense->usage_examples as $example) : ?>
            <tr>
                <td><?= h($example->text) ?></td>
                <td><?= h((string)$example->translation) ?></td>
                <td>
                    <?= $this->Html->link(
                        __('Edit Example'),
                        '/language-dictionary/senses/' . $sense->id . '/examples/' . $example->id . '/edit',
                    ) ?>
                    <?= $this->Form->postLink(
                        __('Delete'),
                        '/language-dictionary/senses/' . $sense->id . '/examples/' . $example->id,
                        ['confirm' => __('Delete this usage example?')],
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No usage examples have been added yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Add Usage Example'),
            '/language-dictionary/senses/' . $sense->id . '/examples/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <h3 id="media" class="mt-4"><?= __('Media') ?></h3>
    <?php if (!empty($sense->attachments)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Attachment ID') ?></th>
                <th><?= __('Asset ID') ?></th>
                <th><?= __('Role') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sense->attachments as $attachment) : ?>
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
            '/language-dictionary/senses/' . $sense->id . '/attachments/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <h3 id="relationships" class="mt-4"><?= __('Relationships') ?></h3>
    <?php if (!empty($sense->sense_relations)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Target Sense ID') ?></th>
                <th><?= __('Relation Type') ?></th>
                <th><?= __('Note') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sense->sense_relations as $relation) : ?>
            <tr>
                <td><?= (int)$relation->target_sense_id ?></td>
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
            '/language-dictionary/senses/' . $sense->id . '/relations/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <p>
        <?= $this->Form->postLink(
            __('Delete Sense'),
            '/language-dictionary/lexical-entries/' . $entryId . '/senses/' . $sense->id,
            ['confirm' => __('Delete this sense?'), 'class' => 'btn btn-outline-danger'],
        ) ?>
    </p>
</div>
