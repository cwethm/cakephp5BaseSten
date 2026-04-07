<?php
$this->assign('title', __('Upload New Asset'));
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4 mb-4"><?= __('Upload Asset') ?></h2>

                    <?= $this->Form->create(null, [
                        'type' => 'file',
                        'enctype' => 'multipart/form-data',
                    ]) ?>

                    <div class="mb-3">
                        <?= $this->Form->control('file', [
                            'type' => 'file',
                            'label' => __('Select File'),
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>

                    <div class="mb-3">
                        <?= $this->Form->control('title', [
                            'label' => __('Title (optional)'),
                            'class' => 'form-control',
                            'required' => false,
                        ]) ?>
                    </div>

                    <div class="d-grid gap-2">
                        <?= $this->Form->button(__('Upload'), ['class' => 'btn btn-primary']) ?>
                        <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-secondary">
                            <?= __('Back to Assets') ?>
                        </a>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
