<?php
$this->assign('title', __('Edit Asset'));
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><?= __('Edit Asset Metadata') ?></h5>
                </div>

                <div class="card-body">
                    <?= $this->Form->create($asset) ?>

                    <div class="mb-3">
                        <?= $this->Form->control('title', [
                            'label' => __('Title'),
                            'class' => 'form-control',
                            'required' => false,
                        ]) ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><?= __('Filename') ?></label>
                        <div class="form-control-plaintext"><?= h($asset->filename) ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><?= __('MIME Type') ?></label>
                        <div class="form-control-plaintext"><?= h($asset->mime_type) ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><?= __('Filesize') ?></label>
                        <div class="form-control-plaintext"><?= h($asset->human_filesize) ?></div>
                    </div>

                    <div class="d-grid gap-2">
                        <?= $this->Form->button(__('Save Changes'), ['class' => 'btn btn-primary']) ?>
                        <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-secondary">
                            <?= __('Cancel') ?>
                        </a>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
