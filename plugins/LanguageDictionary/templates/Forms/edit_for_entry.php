<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
/** @var int $entryId */
/** @var \Cake\Collection\CollectionInterface $formRoles */
$this->assign('title', __('Edit Form: {0}', $form->written_representation ?: $form->id));
?>
<div class="forms form content">
    <h2><?= __('Edit Form') ?></h2>
    <?= $this->element('LanguageDictionary.Forms/form_editor_panel', compact('form', 'entryId', 'formRoles')) ?>

    <?= $this->element('LanguageDictionary.Forms/representations_collection', compact('form')) ?>

    <?= $this->element('LanguageDictionary.Forms/properties_collection', compact('form')) ?>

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
    <div class="table-responsive">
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
    </div>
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
