
<?php
$this->Breadcrumbs->getCrumbs();
    $this->Breadcrumbs->add(
			 $thisdam->parent_dam->name,
			 ['controller' => 'Dams', 'action' => 'browse', $thisdam->parent_dam->id]
		);
			
	echo $this->Breadcrumbs->render(
		 ['class' => 'breadcrumbs-trail'],
		 ['separator' => '<i class="fa fa-angle-right"></i>']
	);
?>

 <table cellpadding="0" cellspacing="0">
        <thead>
            <tr class="pagesortfield">
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"><?= $this->Paginator->sort('dam_asset_type_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('user_id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th scope="col"><?= $this->Paginator->sort('modified') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dams as $dam): ?>
            <tr>
                <td><?= $this->Number->format($dam->id) ?></td>
             	 <?php
 					 		if(!EMPTY($dam->dam_asset_type->category ) AND $dam->dam_asset_type->category == 'folder')
      					{          
      						$thisdamicon = 'folder';	
		               }
		               else
		               {
      						$thisdamicon = 'file';	
		               }
 					 ?>
                   <td> <?= $this->Html->link(__($dam->name), '#', ['class' => $thisdamicon.'link', 'data-folderid' => $dam->id]) ?> </td>
 					
 					 <td><?= $dam->has('dam_asset_type') ? '<i class="fa fa-'.$thisdamicon.' fa-lg"></i>' : '' ?></td>
                <td><?= $dam->has('user') ? $this->Html->link($dam->user->id, ['controller' => 'Users', 'action' => 'view', $dam->user->id]) : '' ?></td>
                <td><?= h($dam->created) ?></td>
                <td><?= h($dam->modified) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $dam->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dam->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $dam->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dam->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
 				<?= $this->Paginator->numbers(array('before' => '<span class="pagenumber">')) ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
 </div>
 
 
<script type="text/javascript">
$(document).ready(function() {


		$('.pagination a, .pagesortfield a').click(function( event ) {
  			event.preventDefault();
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
	
			$.ajax({
				type: 'get',
				url: thisHref,
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
				},
				success: function(response) {
					if (response.error) {
						alert(response.error);
						console.log(response.error);
					}
					if (response.content) {
						$('#pagination-container').html(response.content);
					}
				},
				error: function(e) {
					alert("An error occurred: " + e.responseText.message);
					console.log(e);
				}
			});
		});

		$('.folderlink').click(function( event ) {
  			event.preventDefault();
			var thisid = $(this).data('folderid');
			if (!thisid) {
				return false;
			}
	
			$.ajax({
				type: 'get',
				url: '/digital-asset-manager/dams/browse/'+thisid,
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
				},
				success: function(response) {
					if (response.error) {
						alert(response.error);
						console.log(response.error);
					}
					if (response.content) {
						$('#pagination-container').html(response.content);
						folderid = thisid;
					}
				},
				error: function(e) {
					alert("An error occurred: " + e.responseText.message);
					console.log(e);
				}
			});
		});

});
</script>
