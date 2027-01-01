<?php
/** @var \App\View\AppView $this */
/** @var \Cake\Datasource\Paging\PaginatedInterface $assets */
$this->assign('title', __('Assets'));
?>
<div class="assets index content">
    <h2><?= __('Assets') ?></h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?= __('ID') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Type') ?></th>
                <th><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($assets as $asset): ?>
            <tr>
                <td><?= (int)$asset->id ?></td>
                <td><?= h((string)$asset->name) ?></td>
                <td><?= h((string)($asset->asset_type->name ?? '')) ?></td>
                <td><?= $this->Html->link(__('View'), ['action' => 'view', $asset->id]) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
