<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Datasource\Paging\PaginatedInterface $assetTypes */
$this->assign('title', __('Asset Types'));
?>
<div class="asset-types index content">
    <h2><?= __('Asset Types') ?></h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('ID') ?></th>
                <th><?= __('Category') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($assetTypes as $assetType): ?>
            <tr>
                <td><?= (int)$assetType->id ?></td>
                <td><?= h((string)$assetType->category) ?></td>
                <td><?= h((string)$assetType->name) ?></td>
                <td><?= $this->Html->link(__('View'), ['action' => 'view', $assetType->id]) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
