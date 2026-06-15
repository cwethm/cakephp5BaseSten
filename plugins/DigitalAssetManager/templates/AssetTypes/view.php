<?php
/** @var \App\View\AppView $this */
/** @var \DigitalAssetManager\Model\Entity\AssetType $assetType */
$this->assign('title', __('Asset Type #{0}', $assetType->id));
?>
<div class="asset-types view content">
    <h2><?= __('Asset Type #{0}', $assetType->id) ?></h2>

    <table class="table table-bordered">
        <tr>
            <th><?= __('Category') ?></th>
            <td><?= h((string)$assetType->category) ?></td>
        </tr>
        <tr>
            <th><?= __('Name') ?></th>
            <td><?= h((string)$assetType->name) ?></td>
        </tr>
        <tr>
            <th><?= __('Description') ?></th>
            <td><?= h((string)$assetType->description) ?></td>
        </tr>
    </table>

    <p><?= $this->Html->link(__('Back to Asset Types'), ['action' => 'index']) ?></p>
</div>
