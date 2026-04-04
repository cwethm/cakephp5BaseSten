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

      		 <?php echo $this->element('bookmarks/view_links'); ?> 			
      		 <?php echo $this->element('bookmarks/top_sort_page'); ?>
				 <?php echo $this->element('assets/folder_accord'); ?> 
      		 
      	
      <br style='clear:both;'>
		<ul class="gallery" id="selectopt">
		
		<?php
		if(!EMPTY($assets))
		{
			foreach($assets as $dam)
			{
				/**/
				if(!EMPTY($dam['image_asset']['extension']) )
			   	{		
						$thisext =  $dam['image_asset']['extension']; 
						$withinsertExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $dam['image_asset']['path']);
						$withinsertExt .= "."."56734103";
						$withinsertExt .= ".".$thisext;
					 	$imgurl = "/img/".$withinsertExt;
			   	}
			   	else
			   	{
			   		$thisext = $dam['asset_type']['category'];
			   		$imgurl = "/img/default.png";
			   	} 
			   	
			 	/**/
						/**/
				if(!EMPTY($dam['image_asset']['extension']) )
			  	 {
			  		$withinsertExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $dam['image_asset']['path']);
					$withinsertExt .= "."."56734103";
					$withinsertExt .= ".".$dam['image_asset']['extension'];
				 	$dimgurl ="/img/".$withinsertExt;
				 	$filetype = 'ImageAsset';
			  	 }
				 elseif( !EMPTY($dam->media_asset) && $dam->asset_type_id == 5)
			  	 {
			  		$withinsertExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $dam->media_asset['path']);
					$withinsertExt .= ".d3fab463";
					$withinsertExt .= ".jpg";
				 	$imgurl ="/img/".$withinsertExt;
				 	$filetype = 'MediaAsset';
			  	 }
			  	 else
			  	 {
			  	 	$imgurl = '/img/defaults/'. $dam['asset_type']['name'].'.png';
			  	 }
			   	
			?>
			 	<li class='files ui-state-default gallerythumb' title='<?= h($dam['name']) ?>' data-assettitle='<?= h($dam['name']) ?>' data-assettype='<?= h($dam['asset_type_id']) ?>' data-assetid='<?php echo $dam['id']; ?>'>
					<div class='smiconImgWrapper'>
						<a href='' class='files' data-assetid='<?php echo $dam['id']; ?>'>
							<br style='clear:both;'>
							<img src='<?php echo $imgurl; ?>'>
						</a>
					
					</div>	
					<h5 style='color:black;margin-top:1px;white-space:nowrap;overflow:hidden;'><?= $dam['name'] ?></h5>
				</li>
				<?php
				}
			?>
		</ul>
		<?php
	}
	else
	{
	?>
		<div class="nothingfound">
			<div class="nofiles"></div>
			<span>No files here.</span>
		</div>
	<?php
	}
	?>
	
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
				gotoFolder("bookmarks", 'sm');
		});

		$('.folders a, .breadcrumbs li').click(function( event ) {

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
				gotoFolder(thisid, 'sm');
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
						url: '/digital-asset-manager/assets/get-preview-pane-bm/'+assid+'/'+assettype,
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
						url: '/digital-asset-manager/assets/get-details-pane-bm/'+assid+'/'+assettype,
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
			
			$('#share-selected-button').click(function(event) {
  				event.preventDefault();
				 confirm('not implemented');
			});

		 
	});
</script>

</div>
<?= $this->fetch('scriptBottom') ?>

