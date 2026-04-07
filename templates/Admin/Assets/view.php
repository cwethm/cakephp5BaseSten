<?php
/**
 * @var \App\Model\Entity\Asset $asset
 */
?>

<h1>View Asset #<?= h($asset->id) ?></h1>

<table>
    <tr>
        <th>Filename</th>
        <td><?= h($asset->filename) ?></td>
    </tr>
    <tr>
        <th>Mime Type</th>
        <td><?= h($asset->mime_type) ?></td>
    </tr>
    <tr>
        <th>Filesize</th>
        <td><?= h(number_format($asset->filesize / 1024, 2)) ?> KB</td>
    </tr>
    <tr>
        <th>Created</th>
        <td><?= h($asset->created->format('Y-m-d H:i:s')) ?></td>
    </tr>
</table>
<div class="related metadata">
    <h3>🧠 Metadata</h3>

    <table id="metadata-table" class="table table-striped" data-asset-id="<?= h($asset->id) ?>">
        <thead>
            <tr>
                <th>Field</th>
                <th>Value</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
          
    <?php if (!empty($asset->asset_metadata)) : ?>
          
            <?php foreach ($asset->asset_metadata as $meta): ?>
                <tr class="metadata-entry row-container" data-id="<?= h($meta->id) ?>" data-model="Asset-metadata">
                    <td><strong><?= h($meta->predicate) ?>:</strong></td>
                    <td>
                        <span class="editable" contenteditable="true"><?= h($meta->value) ?></span>
                    </td>
                    <td>
                        <button class="save-meta btn btn-sm btn-primary" data-id="<?= h($meta->id) ?>">💾 Save</button>
                        <button class="delete-meta btn btn-sm btn-danger" data-id="<?= h($meta->id) ?>">🗑️ Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
          
    <?php else : ?>
        <p>No metadata entries found.</p>
    <?php endif; ?>
        </tbody>
    </table>

    <div class="add-metadata-form mt-4">
        <h5>➕ Add Metadata</h5>
        <?= $this->Form->create(null, [
            'id' => 'ajax-add-form',
            'url' => ['controller' => 'AssetMetadata', 'action' => 'add', $asset->id],
            'data-model-name' => 'asset-metadata',
            'data-parent-id' => $asset->id,
            'data-datatable-name' => 'metadata-table',
            'class' => 'ajax-add-form',
        ]) ?>

            <?= $this->Form->control('predicate', [
                'label' => 'Field (e.g. dc:title)',
                'required' => true,
                'id' => 'new-predicate',
            ]) ?>

            <?= $this->Form->control('value', [
                'label' => 'Value',
                'required' => true,
                'id' => 'new-value',
            ]) ?>

            <?= $this->Form->button('➕ Add Metadata', [
                'type' => 'submit',
                'class' => 'ajax-add-row',
            ]) ?>

        <?= $this->Form->end() ?>

    </div>

</div>

<p><?= $this->Html->link('Back to Assets', ['action' => 'index']) ?></p>
