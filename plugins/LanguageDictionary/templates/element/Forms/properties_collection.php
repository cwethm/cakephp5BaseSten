<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
?>
<div
    id="form-<?= (int)$form->id ?>-properties"
    class="form-properties-collection"
    data-sten-component="property-collection"
>
    <h3 id="properties" class="mt-4"><?= __('Form Properties') ?></h3>

    <?php if (!empty($form->form_property_assignments)) : ?>
        <div class="table-responsive">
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
                    <tr id="property-assignment-<?= (int)$assignment->id ?>">
                        <td><?= h($assignment->property_uri) ?></td>
                        <td><?= h($assignment->value_uri) ?></td>
                        <td><?= h($assignment->literal_value) ?></td>
                        <td>
                            <?= $this->ModalLauncher->launchButton(
                                __('Edit Property'),
                                [
                                    'url' => '/language-dictionary/forms/' . (int)$form->id . '/properties/' . (int)$assignment->id . '/edit',
                                    'class' => 'btn btn-outline-primary btn-sm',
                                    'responseMode' => 'fragment',
                                    'allowedTargets' => '#form-property-modal-body,#form-' . (int)$form->id . '-properties',
                                    'modalBodyTarget' => '#form-property-modal-body',
                                    'modalTitle' => __('Edit Form Property'),
                                    'data-sten-key' => 'property-modal-trigger-' . (int)$assignment->id,
                                ],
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
        </div>
    <?php else : ?>
        <p><?= __('No form properties have been added yet.') ?></p>
    <?php endif; ?>

    <p>
        <?= $this->ModalLauncher->launchButton(
            __('Add Property'),
            [
                'url' => '/language-dictionary/forms/' . (int)$form->id . '/properties/add',
                'class' => 'btn btn-outline-primary',
                'responseMode' => 'fragment',
                'allowedTargets' => '#form-property-modal-body,#form-' . (int)$form->id . '-properties',
                'modalBodyTarget' => '#form-property-modal-body',
                'modalTitle' => __('Add Form Property'),
                'data-sten-key' => 'property-add-modal-trigger-' . (int)$form->id,
            ],
        ) ?>
    </p>
</div>
