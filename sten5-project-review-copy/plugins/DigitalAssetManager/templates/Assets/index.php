<?php
$this->assign('title', __('Asset Browser'));
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3"><?= __('Assets') ?></h1>
        <a href="<?= $this->Url->build(['action' => 'upload']) ?>" class="btn btn-primary">
            <?= __('Upload Asset') ?>
        </a>
    </div>

    <div class="row g-3">
        <?php foreach ($assets as $asset): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">
                    <?php if (strpos($asset->mime_type, 'image/') !== false): ?>
                        <img src="/uploads/<?= h($asset->filename) ?>" class="card-img-top" alt="<?= h($asset->title) ?>">
                    <?php else: ?>
                        <div class="card-body d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-file-earmark" style="font-size: 4rem;"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title text-truncate"><?= h($asset->title ?? $asset->filename) ?></h5>
                        <p class="card-text small text-muted">
                            <?= h($asset->mime_type) ?><br>
                            <?= number_format($asset->filesize / 1024, 1) ?> KB
                        </p>
                        <a href="<?= $this->Url->build(['action' => 'view', $asset->id]) ?>" class="btn btn-sm btn-outline-primary w-100">
                            <?= __('View') ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <?= $this->Paginator->numbers(['class' => 'pagination']) ?>
    </div>
</div>
