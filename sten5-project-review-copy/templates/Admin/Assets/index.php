<h1>Media Manager 📂</h1>
 
 <div class="search-box">
    <?= $this->Form->create(null, ['type' => 'get']) ?>
        <?= $this->Form->control('q', [
            'label' => false,
            'placeholder' => 'Search filename...',
            'value' => $this->request->getQuery('q'),
        ]) ?>
        <?= $this->Form->button('Search') ?>
    <?= $this->Form->end() ?>
</div>

<div style="margin-bottom:20px;">
    <?= $this->Html->link('All', ['action' => 'index'], ['class' => 'button']) ?>
    <?= $this->Html->link('Images', ['action' => 'index', '?' => ['type' => 'images']], ['class' => 'button']) ?>
    <?= $this->Html->link('Documents', ['action' => 'index', '?' => ['type' => 'documents']], ['class' => 'button']) ?>
    <?= $this->Html->link('Upload New Asset', ['action' => 'add'], ['class' => 'button', 'style' => 'float:right;']) ?>
</div>

<?= $this->Form->create(null, ['url' => ['action' => 'bulkDelete']]) ?>
<table>
    <thead>
        <tr>
            <th><?= $this->Form->checkbox('checkall', ['id' => 'checkall']) ?></th>
            <th>ID</th>
            <th>Filename</th>
            <th>Filesize</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($assets as $asset): ?>
        <tr>
            <td><?= $this->Form->checkbox('ids[]', ['value' => $asset->id]) ?></td>
<td>
    <?php
    $fileExtension = strtolower(pathinfo($asset->filename, PATHINFO_EXTENSION));
    $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);

    if ($isImage) {
        echo $this->Html->image('/' . $asset->path, ['style' => 'height: 60px;']);
    } else {
        echo $this->Html->image('/img/file-icon.png', ['style' => 'height: 40px;']);
    }
    ?>
</td>
            <td><?= $asset->id ?></td>
            <td><?= h($asset->filename) ?></td>
            <td><?= number_format($asset->filesize / 1024, 2) ?> KB</td>
            <td><?= $asset->created->i18nFormat('yyyy-MM-dd HH:mm') ?></td>
            <td>
                <?= $this->Html->link('Delete', ['action' => 'delete', $asset->id], ['confirm' => 'Are you sure?']) ?>
            </td>
            <td>
                <?php if ($asset->path): ?>
                    <?= $this->Html->link(
                        '<i class="bi bi-download"></i> Download', 
                        '/' . $asset->path, 
                        ['escape' => false, 'download' => true, 'class' => 'btn btn-sm btn-success']
                    ) ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div style="margin-top:10px;">
    <?= $this->Form->submit('Delete Selected', ['class' => 'button']) ?>
</div>
<?= $this->Form->end() ?>


<div class="paginator">
    <?= $this->Paginator->prev('« Previous') ?>
    <?= $this->Paginator->numbers() ?>
    <?= $this->Paginator->next('Next »') ?>
</div>

<?= $this->Html->scriptBlock("
    document.getElementById('checkall').addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('input[name=\"ids[]\"]');
        checkboxes.forEach(cb => cb.checked = e.target.checked);
    });
") ?>
