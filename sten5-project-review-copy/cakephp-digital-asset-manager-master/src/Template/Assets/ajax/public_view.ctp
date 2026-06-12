<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('Edit Asset'), ['action' => 'edit', $asset->id]) ?> </li>
        <li><?= $this->Form->postLink(__('Delete Asset'), ['action' => 'delete', $asset->id], ['confirm' => __('Are you sure you want to delete # {0}?', $asset->id)]) ?> </li>
        <li><?= $this->Html->link(__('List Assets'), ['action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Asset'), ['action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Parent Assets'), ['controller' => 'Assets', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Parent Asset'), ['controller' => 'Assets', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Users'), ['controller' => 'Users', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New User'), ['controller' => 'Users', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Asset Types'), ['controller' => 'AssetTypes', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Asset Type'), ['controller' => 'AssetTypes', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Data Blobs'), ['controller' => 'DataBlobs', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Data Blob'), ['controller' => 'DataBlobs', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Tags'), ['controller' => 'Tags', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Collected Assets'), ['controller' => 'CollectedAssets', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Collected Asset'), ['controller' => 'CollectedAssets', 'action' => 'add']) ?> </li>
        <li><?= $this->Html->link(__('List Meta Infos'), ['controller' => 'MetaInfos', 'action' => 'index']) ?> </li>
        <li><?= $this->Html->link(__('New Meta Info'), ['controller' => 'MetaInfos', 'action' => 'add']) ?> </li>
    </ul>
</nav>
<div class="assets view large-9 medium-8 columns content">
    <h3><?= h($asset->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Parent Asset') ?></th>
            <td><?= $asset->has('parent_asset') ? $this->Html->link($asset->parent_asset->name, ['controller' => 'Assets', 'action' => 'view', $asset->parent_asset->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Slug') ?></th>
            <td><?= h($asset->slug) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('User') ?></th>
            <td><?= $asset->has('user') ? $this->Html->link($asset->user->username, ['controller' => 'Users', 'action' => 'view', $asset->user->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($asset->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Asset Type') ?></th>
            <td><?= $asset->has('asset_type') ? $this->Html->link($asset->asset_type->name, ['controller' => 'AssetTypes', 'action' => 'view', $asset->asset_type->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($asset->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Lft') ?></th>
            <td><?= $this->Number->format($asset->lft) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Rght') ?></th>
            <td><?= $this->Number->format($asset->rght) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Tag Count') ?></th>
            <td><?= $this->Number->format($asset->tag_count) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($asset->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($asset->modified) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Description') ?></h4>
        <?= $this->Text->autoParagraph(h($asset->description)); ?>
    </div>
    <div class="related">
        <h4><?= __('Related Assets') ?></h4>
        <?php if (!empty($asset->child_assets)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Parent Id') ?></th>
                <th scope="col"><?= __('Lft') ?></th>
                <th scope="col"><?= __('Rght') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Tag Count') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Description') ?></th>
                <th scope="col"><?= __('Asset Type Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($asset->child_assets as $childAssets): ?>
            <tr>
                <td><?= h($childAssets->id) ?></td>
                <td><?= h($childAssets->parent_id) ?></td>
                <td><?= h($childAssets->lft) ?></td>
                <td><?= h($childAssets->rght) ?></td>
                <td><?= h($childAssets->slug) ?></td>
                <td><?= h($childAssets->tag_count) ?></td>
                <td><?= h($childAssets->user_id) ?></td>
                <td><?= h($childAssets->name) ?></td>
                <td><?= h($childAssets->description) ?></td>
                <td><?= h($childAssets->asset_type_id) ?></td>
                <td><?= h($childAssets->created) ?></td>
                <td><?= h($childAssets->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Assets', 'action' => 'view', $childAssets->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Assets', 'action' => 'edit', $childAssets->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Assets', 'action' => 'delete', $childAssets->id], ['confirm' => __('Are you sure you want to delete # {0}?', $childAssets->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Data Blobs') ?></h4>
        <?php if (!empty($asset->data_blobs)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Asset Id') ?></th>
                <th scope="col"><?= __('Blob Contents') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($asset->data_blobs as $dataBlobs): ?>
            <tr>
                <td><?= h($dataBlobs->id) ?></td>
                <td><?= h($dataBlobs->asset_id) ?></td>
                <td><?= h($dataBlobs->blob_contents) ?></td>
                <td><?= h($dataBlobs->created) ?></td>
                <td><?= h($dataBlobs->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'DataBlobs', 'action' => 'view', $dataBlobs->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'DataBlobs', 'action' => 'edit', $dataBlobs->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'DataBlobs', 'action' => 'delete', $dataBlobs->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dataBlobs->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Tags') ?></h4>
        <?php if (!empty($asset->tags)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Namespace') ?></th>
                <th scope="col"><?= __('Slug') ?></th>
                <th scope="col"><?= __('Label') ?></th>
                <th scope="col"><?= __('Counter') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col"><?= __('Tag Key') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($asset->tags as $tags): ?>
            <tr>
                <td><?= h($tags->id) ?></td>
                <td><?= h($tags->namespace) ?></td>
                <td><?= h($tags->slug) ?></td>
                <td><?= h($tags->label) ?></td>
                <td><?= h($tags->counter) ?></td>
                <td><?= h($tags->created) ?></td>
                <td><?= h($tags->modified) ?></td>
                <td><?= h($tags->tag_key) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'Tags', 'action' => 'view', $tags->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'Tags', 'action' => 'edit', $tags->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Tags', 'action' => 'delete', $tags->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tags->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Collected Assets') ?></h4>
        <?php if (!empty($asset->collected_assets)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Asset Id') ?></th>
                <th scope="col"><?= __('User Id') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($asset->collected_assets as $collectedAssets): ?>
            <tr>
                <td><?= h($collectedAssets->id) ?></td>
                <td><?= h($collectedAssets->asset_id) ?></td>
                <td><?= h($collectedAssets->user_id) ?></td>
                <td><?= h($collectedAssets->created) ?></td>
                <td><?= h($collectedAssets->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'CollectedAssets', 'action' => 'view', $collectedAssets->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'CollectedAssets', 'action' => 'edit', $collectedAssets->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'CollectedAssets', 'action' => 'delete', $collectedAssets->id], ['confirm' => __('Are you sure you want to delete # {0}?', $collectedAssets->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <div class="related">
        <h4><?= __('Related Meta Infos') ?></h4>
        <?php if (!empty($asset->meta_infos)): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th scope="col"><?= __('Id') ?></th>
                <th scope="col"><?= __('Name') ?></th>
                <th scope="col"><?= __('Value') ?></th>
                <th scope="col"><?= __('Created') ?></th>
                <th scope="col"><?= __('Modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php foreach ($asset->meta_infos as $metaInfos): ?>
            <tr>
                <td><?= h($metaInfos->id) ?></td>
                <td><?= h($metaInfos->name) ?></td>
                <td><?= h($metaInfos->value) ?></td>
                <td><?= h($metaInfos->created) ?></td>
                <td><?= h($metaInfos->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['controller' => 'MetaInfos', 'action' => 'view', $metaInfos->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['controller' => 'MetaInfos', 'action' => 'edit', $metaInfos->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'MetaInfos', 'action' => 'delete', $metaInfos->id], ['confirm' => __('Are you sure you want to delete # {0}?', $metaInfos->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
