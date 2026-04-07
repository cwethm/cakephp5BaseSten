<?php
/**
 * @var \Cake\ORM\ResultSet $assets
 */
?>

<h1>Media Browser</h1>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
<?php foreach ($assets as $asset): ?>
    <div style="border: 1px solid #ccc; padding: 10px; width: 200px; text-align: center;">
        <?php
            $ext = pathinfo($asset->filename, PATHINFO_EXTENSION);
            $isImage = str_starts_with($asset->mime_type, 'image/');
            $previewUrl = $isImage
                ? $this->Url->build("/" . $asset->filename)
                : '/img/file-icon.png';
        ?>
        <div style="height: 150px; overflow: hidden; margin-bottom: 10px;">
            <img src="<?= h($previewUrl) ?>" alt="" style="max-width: 100%; max-height: 100%;">
        </div>
        <div><strong><?= h(basename($asset->filename)) ?></strong></div>
        <div style="font-size: 12px;">
            <?= h($asset->mime_type) ?><br>
            <?= h(number_format($asset->filesize / 1024, 2)) ?> KB<br>
            Uploaded: <?= h($asset->created->format('Y-m-d')) ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div class="paginator">
    <?= $this->Paginator->prev('« Previous') ?>
    <?= $this->Paginator->numbers() ?>
    <?= $this->Paginator->next('Next »') ?>
</div>
