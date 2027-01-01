<?php
/** @var \App\View\AppView $this */
/** @var \DigitalAssetManager\Model\Entity\Asset $asset */
$this->assign('title', __('Asset #{0}', $asset->id));
?>
<div class="assets view content">
    <h2><?= __('Asset #{0}', $asset->id) ?></h2>

    <table class="table table-bordered">
        <tr>
            <th><?= __('Name') ?></th>
            <td><?= h((string)$asset->name) ?></td>
        </tr>
        <tr>
            <th><?= __('Type') ?></th>
            <td><?= h((string)($asset->asset_type->name ?? '')) ?></td>
        </tr>
        <tr>
            <th><?= __('User ID') ?></th>
            <td><?= h((string)$asset->user_id) ?></td>
        </tr>
    </table>

    <p><?= $this->Html->link(__('Back to Assets'), ['action' => 'index']) ?></p>
</div>
