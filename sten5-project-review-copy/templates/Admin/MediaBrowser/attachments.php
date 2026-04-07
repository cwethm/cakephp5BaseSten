<?php
/**
 * @var \Cake\ORM\ResultSet $attachments
 */
?>

<h1>Media Attachments</h1>

<form method="get" action="">
    <label for="model">Filter by Model:</label>
    <input type="text" name="model" id="model" value="<?= h($this->request->getQuery('model')) ?>">
    <button type="submit">Filter</button>
</form>

<br>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
<?php foreach ($attachments as $attachment): ?>
    <div style="border: 1px solid #ccc; padding: 10px; width: 200px; text-align: center;">
        <?php
            $asset = $attachment->asset;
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
            Related: <?= h($attachment->model) ?> (ID: <?= h($attachment->foreign_key) ?>)<br>
            Type: <?= h($attachment->type) ?><br>
            Uploaded: <?= h($attachment->created->format('Y-m-d')) ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div class="paginator">
    <?= $this->Paginator->prev('« Previous') ?>
    <?= $this->Paginator->numbers() ?>
    <?= $this->Paginator->next('Next »') ?>
</div>
