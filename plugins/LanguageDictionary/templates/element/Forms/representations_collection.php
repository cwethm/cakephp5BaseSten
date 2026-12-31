<?php
/** @var \App\View\AppView $this */
/** @var \LanguageDictionary\Model\Entity\Form $form */
?>
<div
    id="form-<?= (int)$form->id ?>-representations"
    class="representations-collection"
    data-sten-component="representation-collection"
>
    <h3 id="representations" class="mt-4"><?= __('Representations') ?></h3>

    <?php if (!empty($form->form_representations)) : ?>
        <div class="table-responsive">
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
                    <tr id="representation-<?= (int)$representation->id ?>">
                        <td><?= h($representation->display_value) ?></td>
                        <td><?= h($representation->representation_type) ?></td>
                        <td><?= $representation->is_preferred ? __('Yes') : __('No') ?></td>
                        <td>
                            <?= $this->ModalLauncher->launchButton(
                                __('Edit Representation'),
                                [
                                    'url' => '/language-dictionary/forms/' . (int)$form->id . '/representations/' . (int)$representation->id . '/edit',
                                    'class' => 'btn btn-outline-primary btn-sm',
                                    'responseMode' => 'fragment',
                                    'allowedTargets' => '#representation-modal-body,#form-' . (int)$form->id . '-representations',
                                    'modalBodyTarget' => '#representation-modal-body',
                                    'modalTitle' => __('Edit Representation'),
                                    'data-sten-modal-context' => (string)$representation->display_value,
                                    'data-sten-key' => 'representation-modal-trigger-' . (int)$representation->id,
                                ],
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php else : ?>
        <p><?= __('No representations have been added yet.') ?></p>
    <?php endif; ?>

    <p><?= $this->Html->link(
        __('Add Representation'),
        '/language-dictionary/forms/' . (int)$form->id . '/representations/add',
        ['class' => 'btn btn-outline-secondary'],
    ) ?></p>
</div>
