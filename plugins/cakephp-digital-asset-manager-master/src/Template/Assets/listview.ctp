<div class="assets index content" style='padding: 15px;'>
  <table class="table table-striped" style='margin: 23px;'>
    <thead>
      <tr>
          <th style='width: 61px;' scope="col"><?= $this->Paginator->sort('id') ?></th>
          <th style='width: 144px;' scope="col"><?= $this->Paginator->sort('parent_id') ?></th>
          <th scope="col"><?= $this->Paginator->sort('name') ?></th>
          <th scope="col"><?= $this->Paginator->sort('description') ?></th>
          <th style='width: 121px' scope="col"><?= __('tags') ?></th>
          <th style='width: 72px' scope="col"><?= $this->Paginator->sort('asset_type_id') ?></th>
          <th style='width: 71px' scope="col"><?= $this->Paginator->sort('user_id') ?></th>
          <th style='width: 64px' scope="col"><?= $this->Paginator->sort('created') ?></th>
          <th style='width: 64px' scope="col"><?= $this->Paginator->sort('modified') ?></th>
          <th style='width: 55px' scope="col" class="actions"><?= __('Actions') ?></th>
      </tr>
    </thead>
    <tbody>
    <?php
    foreach($assets as $asset)
    {
		 ?>
		   <tr>
		     <td><?= h($asset['id']) ?></td>
		     <td><?= h($asset['parent_id']) ?></td>
		     <td><?= h($asset['name']) ?></td>
		     <td><?= h($asset['description']) ?></td>
		     <td><?= h($asset['tags']) ?></td>
		     <td><?= $asset->has('asset_type') ? $this->Html->link($asset->asset_type->name, ['controller' => 'AssetTypes', 'action' => 'view', $asset->asset_type->id]) : '' ?></td>
		     <td><?= h($asset['user_id']) ?></td>
		     <td><?= h( $asset['created']) ?></td>
		     <td><?= h( $asset['modified']) ?></td>
		     <td><button class='actions'>actions</button></td>
		   </tr>
		   <?php
     }
     ?>
    </tbody>
 </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
 </div>
