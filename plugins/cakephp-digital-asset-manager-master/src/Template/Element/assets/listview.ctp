<div id="browser" class="filemanager">
	<?php
	
	foreach($crumbs as $crumb)
	{
		// Add at the end of the trail
			if($asset['id'] !== $crumb->id)
			{
				$this->Breadcrumbs->add(
					 $crumb->name,
					 ['controller' => 'assets', 'action' => 'browser', $crumb->id],
					 [
		  				'data-assetid' => $crumb->id,
		  				'class' => 'imacrumb'
		  			 ]
				);
				
			}
			else
			{
				$this->Breadcrumbs->add(
						 $crumb->name,
						 null,
						  [
		  						'class' => 'active'
		  				  ]
					);
				
			}
	}
?>
		<div class="breadcrumbs">
			<?php
				echo $this->Breadcrumbs->render(
					 ['class' => 'breadcrumb'],
					 ['separator' => '<i class="fa fa-angle-right"></i>']
				);
			?>
		</div>
		
					 <?= $this->Flash->render() ?>

      <div style='width: 100%;'> 
			<?php echo $this->element('assets/view_links'); ?> 
			<?php echo $this->element('assets/top_sort_page'); ?>
			<?php echo $this->element('assets/folder_accord'); ?> 
      	
      <br style='clear:both;'>
<div class="ui-widget-content assets index content" style='padding: 15px;'>
  <table class="table table-striped" style='margin: 23px;'>
    <thead>
      <tr class="pagesortfield">
          <th style='width: 42px;' scope="col"><?= $this->Paginator->sort('id') ?></th>
          <th style='width: 42px;' scope="col"><?= $this->Paginator->sort('parent_id') ?></th>
          <th style='width: 72px' scope="col"><?= $this->Paginator->sort('asset_type_id') ?></th>
          <th scope="col"><?= $this->Paginator->sort('name') ?></th>
          <th scope="col"><?= $this->Paginator->sort('description') ?></th>
          <th style='width: 121px' scope="col"><?= __('tags') ?></th>
          <th style='width: 71px' scope="col"><?= $this->Paginator->sort('user_id') ?></th>
          <th style='width: 64px' scope="col"><?= $this->Paginator->sort('created') ?></th>
          <th style='width: 64px' scope="col"><?= $this->Paginator->sort('modified') ?></th>
          <th style='width: 55px' scope="col" class="actions"><?= __('Actions') ?></th>
      </tr>
    </thead>
    <tbody>
    <?php
    /*
    foreach($folders as $folder)
    {
		 ?>
		   <tr>
		     <td style='width: 42px;' class='allbreak'><?= h($folder['id']) ?></td>
		     <td style='width: 42px;' class='allbreak'><?= h($folder['parent_id']) ?></td>
		     <td style='width: 72px;' class='allbreak'><?= $asset->has('asset_type') ? '<a href="" data-assetid="'.$folder['id'].'" title="documents" class="listfolders">
		      <span style="position: relative; z-index: 99; top: 23px; left: 23px;">'.count($folder['child_assets']).' items</span>
				<span class="icon folder full"></span></a>'  : '?' ?></td>
		     <td><a href="#" class='folders' data-assetid='<?= __($folder['id']) ?>'><?= h($folder['name']) ?></td>
		     <td><?= h($folder['description']) ?></td>
		     <td><?= h('hi') ?></td>
		     <td><?= h($asset['user_id']) ?></td>
		     <td><?= h( $asset['created']) ?></td>
		     <td><?= h( $asset['modified']) ?></td>
		     <td><button class='actions'>actions</button></td>
		   </tr>
		   <?php
     } /**/
    foreach($assets as $dam)
    {
				$imgurl = "";
				$extraclasses = "";
								
				if(!EMPTY($dam['file_asset']) )
				{		   	
					$thisext =  $dam['file_asset']['extension']; 
					$damfile = $dam['file_asset'];
				}
				elseif(!EMPTY($dam['media_asset']) )
				{		   	
					$thisext =  $dam['media_asset']['extension']; 
					$damfile = $dam['media_asset'];
					$extraclasses .= " thumbicon";
					$withinsertExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $damfile['path']);
					$withinsertExt .= "."."d3fab463";
					if(file_exists(WWW_ROOT.DS.'img'.DS.$withinsertExt.'.png'))
				 	{
				 		$imgurl ="/img/".$withinsertExt.'.png';
				 	}
				 	elseif(file_exists(WWW_ROOT.DS.'img'.DS.$withinsertExt.'.jpg'))
				 	{
				 		$imgurl ="/img/".$withinsertExt.'.jpg';
				 	}
				 	else
				 	{
				 		$imgurl = null;
				 	}
				}
				elseif(!EMPTY($dam['image_asset']) )
				{		   	
					$damfile = $dam['image_asset'];
					$thisext =  $damfile['extension']; 
					$extraclasses .= " thumbicon";
					$thisext =  $damfile['extension']; 
					$extraclasses .= " thumbicon";
					$thisext =  $damfile['extension']; 
					$withinsertExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $damfile['path']);
					$withinsertExt .= "."."56734103";
					$withinsertExt .= ".".$damfile['extension'];
				 	$imgurl ="/img/".$withinsertExt;
				}
			  	 else
			  	 {
			  	 	$imgurl = '/img/defaults/'. $dam['asset_type']['name'].'.png';
			  	 }
			   	
			?>
		   <tr>
		     <td style='width: 42px;' class='allbreak'><?= h($dam['id']) ?></td>
		     <td style='width: 42px;' class='allbreak'><?= h($dam['parent_id']) ?></td>
		     <td style='width: 72px;' class='allbreak'>
		   	  <a href='' class='files' data-assetid='<?php echo $dam['id']; ?>'>

							<span class="icon file f-<?php echo $thisext; ?><?php echo $extraclasses; ?>"><?php
							if(!EMPTY($imgurl))
							{
								echo $this->Html->image($imgurl, 
											[
												'width' => 56,
												'height' => 69
											]);
							}
							echo  $thisext; 
						?>
						</span>

						</a>
				</td>
		     <td><a href='#' class='files' data-assetid='<?= h($dam['id']) ?>'><?= h($dam['name']) ?></a></td>
		     <td><?= h($dam['description']) ?></td>
		     <td><?= h('hi') ?></td>
		     <td><?= h($dam['user_id']) ?></td>
		     <td><?= h( $dam['created']) ?></td>
		     <td><?= h( $dam['modified']) ?></td>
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
 
 
 
<script type="text/javascript">
<?php 
	$addthisass = [];
	foreach($assets as $addass)
	{
	  $addthisass[] = array($addass['id'] => $addass);
	}
?>
var damarray = <?php echo json_encode($addthisass); ?>;
			
$(document).ready(function() {

	$.ajax({
		type: 'get',
		url: '/digital-asset-manager/assets/getwestfolders/'+thisfolderid+'/',
		beforeSend: function(xhr) {
			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		},
		success: function(response) {
			if (response.error) {
				alert(response.error);
				console.log(response.error);
			}
			if (response.content) {
				$('#westfolderlistdiv').html(response.content);
			}
		},
		error: function(e) {
			alert("An error occurred: " + e.responseText.message);
			console.log(e);
		},
		dataType: 'json',
		global: false
	});
	  // Handler for .ready() called.
		 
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

		$("#refreshthisfolderbutton").click(function( event ) {
  			event.preventDefault();
				gotoFolder(thisfolderid, 'list');
		});

		$('a.listfolders, .breadcrumbs li').click(function( event ) {

  			event.preventDefault();
  			if($(this).hasClass( "imacrumb" ) || !$('#selectablebrowsingcheck').prop('checked'))
  			{
				thisid = $(this).data('assetid');
				if (!thisid) {
					return false;
				}
				thisfolderid = thisid;
				/*$.ajax({
					type: 'get',
					url: '/digital-asset-manager/assets/browse/'+thisid,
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
				
					
				/**/
				gotoFolder(thisid, 'list');
			}

			 
		});
		
		$('.files, .files a').click(function( event ) {
		  			event.preventDefault();
					var assid = "";
					var asstit = "";
					var assettype ="";
					var assid = $(this).data('assetid');
					var asstit = $(this).data('assettitle');
					var assettype = $(this).data('assettype');
					if (!assid) {
						return false;
					}
					// myprevdata = damarray[ assid ];
					
					$('#dialogBox div.ui-layout-north').html("<h1>" + asstit + "</h1>");
		 			$.ajax({
						type: 'post',
						url: '/digital-asset-manager/assets/get-preview-pane/'+assid+'/'+assettype,
						success: function(response) {
							if (response.error) {
								//alert(response.error);
								console.log(response.error);
							}
							if (response.content) {
								$('#dialogBox div.ui-layout-center').html(response.content);
							}
						},
						error: function(e) {
							//alert("An error occurred: " + e.responseText.message);
							console.log(e);
						}
					});
		 			$.ajax({
						type: 'post',
						url: '/digital-asset-manager/assets/get-details-pane/'+assid+'/'+assettype,
						beforeSend: function(xhr) {
							xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
						},
						success: function(response) {
							if (response.error) {
								//alert(response.error);
								console.log(response.error);
							}
							if (response.content) {
								$('#dialogBox div.ui-layout-east').html(response.content);
							}
						},
						error: function(e) {
							//alert("An error occurred: " + e.responseText.message);
							console.log(e);
						}
					});

					$("#dialogBox").dialog('open');
			});	  
	
		 
	});
</script>


<?= $this->fetch('scriptBottom') ?>

</div>
