<?php
/**
 * @var \Cake\ORM\ResultSet $attachments
 */
?>
<h1>Attachments</h1>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Model</th>
            <th>Foreign Key</th>
            <th>Type</th>
            <th>Asset</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($attachments as $attachment): ?>
        <tr>
            <td><?= h($attachment->id) ?></td>
            <td><?= h($attachment->model) ?></td>
            <td><?= h($attachment->foreign_key) ?></td>
            <td><?= h($attachment->type) ?></td>
            <td>
                <?php if (!empty($attachment->asset)): ?>
                    <?= h($attachment->asset->name) ?>
                <?php else: ?>
                    <em>No Asset Linked</em>
                <?php endif; ?>
            </td>
            <td><?= h($attachment->created->format('Y-m-d H:i:s')) ?></td>
            <td>
                <?= $this->Form->postLink('Delete', ['action' => 'delete', $attachment->id], ['confirm' => 'Are you sure?']) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="paginator">
    <?= $this->Paginator->prev('« Previous') ?>
    <?= $this->Paginator->numbers() ?>
    <?= $this->Paginator->next('Next »') ?>
</div>
