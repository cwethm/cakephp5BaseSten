<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
/** @var int $entryId */
/** @var \Cake\Collection\CollectionInterface $formRoles */
$this->assign('title', __('Edit Form: {0}', $form->written_representation ?: $form->id));
?>
<div class="forms form content">
    <h2><?= __('Edit Form') ?></h2>

    <?= $this->Form->create($form, [
        'type' => 'patch',
        'url' => '/language-dictionary/lexical-entries/' . $entryId . '/forms/' . $form->id,
    ]) ?>
    <fieldset>
        <?= $this->Form->control('form_role_id', ['options' => $formRoles, 'empty' => __('-- none --'), 'required' => false]) ?>
        <?= $this->Form->control('is_canonical', ['type' => 'checkbox']) ?>
        <?= $this->Form->control('order_index', ['required' => false]) ?>
        <?= $this->Form->hidden('lock_version') ?>
    </fieldset>
    <?= $this->Form->button(__('Save Form'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(
        __('Back to Entry'),
        '/language-dictionary/lexical-entries/' . $entryId . '/edit#forms',
        ['class' => 'btn btn-outline-secondary ms-2'],
    ) ?>
    <?= $this->Form->end() ?>

    <h3 id="representations" class="mt-4"><?= __('Representations') ?></h3>
    <?php if (!empty($form->form_representations)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Value') ?></th>
                <th><?= __('Type') ?></th>
                <th><?= __('Preferred') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($form->form_representations as $representation) : ?>
            <tr>
                <td><?= h($representation->display_value) ?></td>
                <td><?= h($representation->representation_type) ?></td>
                <td><?= $representation->is_preferred ? __('Yes') : __('No') ?></td>
                <td>
                    <?= $this->Html->link(
                        __('Edit Representation'),
                        '/language-dictionary/forms/' . $form->id . '/representations/' . $representation->id . '/edit',
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No representations have been added yet.') ?></p>
    <?php endif; ?>

    <h3 id="properties" class="mt-4"><?= __('Form Properties') ?></h3>
    <?php if (!empty($form->form_property_assignments)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Property') ?></th>
                <th><?= __('Value URI') ?></th>
                <th><?= __('Literal') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($form->form_property_assignments as $assignment) : ?>
            <tr>
                <td><?= h($assignment->property_uri) ?></td>
                <td><?= h($assignment->value_uri) ?></td>
                <td><?= h($assignment->literal_value) ?></td>
                <td>
                    <?= $this->Html->link(
                        __('Edit Property'),
                        '/language-dictionary/forms/' . $form->id . '/properties/' . $assignment->id . '/edit',
                    ) ?>
                    <?= $this->Form->postLink(
                        __('Delete'),
                        '/language-dictionary/forms/' . $form->id . '/properties/' . $assignment->id,
                        ['confirm' => __('Delete this property assignment?')],
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
    <p><?= __('No form properties have been added yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->Html->link(
            __('Add Property'),
            '/language-dictionary/forms/' . $form->id . '/properties/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>

    <h3 id="media" class="mt-4"><?= __('Media') ?></h3>
    <p><?= __('Attachment linking for forms is not available yet in this temporary Slice 6 integration.') ?></p>
    <?= $this->Form->create(null, [
        'url' => '/language-dictionary/forms/' . $form->id . '/attachments',
    ]) ?>
    <fieldset>
        <?= $this->Form->control('asset_id', ['type' => 'number', 'required' => false]) ?>
        <?= $this->Form->control('type', ['required' => false]) ?>
    </fieldset>
    <?= $this->Form->button(__('Try Attach (Stub)'), ['class' => 'btn btn-outline-secondary']) ?>
    <?= $this->Form->end() ?>

    <h3 id="relationships" class="mt-4"><?= __('Relationships') ?></h3>
    <?php if (!empty($form->form_relations)) : ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('Target Form ID') ?></th>
                <th><?= __('Relation Type') ?></th>
                <th><?= __('Note') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($form->form_relations as $relation) : ?>
            <tr>
                <td><?= (int)$relation->target_form_id ?></td>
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
            '/language-dictionary/forms/' . $form->id . '/relations/add',
            ['class' => 'btn btn-outline-primary'],
        ) ?>
    </p>
</div>
