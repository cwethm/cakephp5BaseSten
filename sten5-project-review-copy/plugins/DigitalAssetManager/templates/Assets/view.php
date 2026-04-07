<?php
$this->assign('title', __('Asset Details'));
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><?= h($asset->title ?? $asset->filename) ?></h5>
                    <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm btn-secondary">
                        <?= __('Back to Assets') ?>
                    </a>
                </div>

                <div class="card-body text-center">

                    <?php if (strpos($asset->mime_type, 'image/') !== false): ?>
                        <img src="/uploads/<?= h($asset->filename) ?>" alt="<?= h($asset->title) ?>" class="img-fluid mb-4" style="max-height: 400px;">
                    <?php elseif (strpos($asset->mime_type, 'audio/') !== false): ?>
                        <audio controls class="w-100 mb-4">
                            <source src="/uploads/<?= h($asset->filename) ?>" type="<?= h($asset->mime_type) ?>">
                            <?= __('Your browser does not support the audio element.') ?>
                        </audio>
                    <?php elseif (strpos($asset->mime_type, 'video/') !== false): ?>
                        <video controls class="w-100 mb-4" style="max-height: 400px;">
                            <source src="/uploads/<?= h($asset->filename) ?>" type="<?= h($asset->mime_type) ?>">
                            <?= __('Your browser does not support the video tag.') ?>
                        </video>
                    <?php else: ?>
                        <i class="bi bi-file-earmark-text" style="font-size: 6rem;"></i>
                        <p class="text-muted"><?= __('No preview available') ?></p>
                    <?php endif; ?>

                    <div class="text-start mt-4">
                        <p><strong><?= __('Filename:') ?></strong> <?= h($asset->filename) ?></p>
                        <p><strong><?= __('MIME Type:') ?></strong> <?= h($asset->mime_type) ?></p>
                        <p><strong><?= __('Size:') ?></strong> <?= h($asset->human_filesize) ?></p>
                        <p><strong><?= __('Uploaded:') ?></strong> <?= $asset->created?->i18nFormat('yyyy-MM-dd HH:mm') ?></p>
                    </div>
                    <div>
                        <?= $this->Form->postLink(
                            __('Delete Asset'),
                            ['action' => 'delete', $asset->id],
                            [
                                'confirm' => __('Are you sure you want to delete "{0}"?', $asset->title ?? $asset->filename),
                                'class' => 'btn btn-danger btn-sm ms-2'
                            ]
                        ) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
