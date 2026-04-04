<div id="browser" class="filemanager">
	<?php
	

				$this->Breadcrumbs->add(
					 'home',
					 ['controller' => 'assets', 'action' => 'browse', $homefolder->id],
					 [
		  				'data-assetid' => $homefolder->id,
		  				'class' => 'imacrumb'
		  			 ]
				);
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

      		 <?php echo $this->element('assets/search_view_links'); ?> 
      		 
      		 <?php echo $this->element('assets/top_sort_page'); ?> 


      	
      <br style='clear:both;'>
		<ul class="data" id="selectopt">
		
		
		<?php
 	
		if(!EMPTY($assets))
		{
			foreach($assets as $dam)
			{
			
			if($dam->asset_type['category'] == 'collections')
			{
				$extraclasses = "";
				if($dam->asset_type_id == '11')
				{
					$extraclasses .= " gallery";
				}
				if(!EMPTY($dam['child_assets']))
				{
					$extraclasses .= " full";
				}
			?>
				<li class="folders ui-state-default<?php echo $extraclasses; ?>"  data-assetid="<?php echo $dam['id']; ?>">
				<a href="" data-assetid="<?php echo $dam['id']; ?>" id="folder_a_<?php echo $dam['id']; ?>" title="<?php echo $dam['name']; ?>" class="folders"><span class="icon folder<?php echo $extraclasses; ?>"></span><span class="name"><?php echo $dam['name']; ?></span> <span class="details"><?php echo count($dam['child_assets']); ?> items</span></a>
				</li>
			<?php
			}
			else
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
			   		$thisext = $dam['asset_type']['category'];
			   	} 
			   ?>
			   
			   <li class="files ui-state-default<?php echo $extraclasses; ?>" data-assettype="<?php echo $dam['asset_type_id']; ?>" data-assetid="<?php echo $dam['id']; ?>"  data-assettitle="<?php echo $dam['name']; ?>"><a href="#" data-assettype="<?php echo $dam['asset_type_id']; ?>" data-assetid="<?php echo $dam['id']; ?>"  data-assettitle="<?php echo $dam['name']; ?>" title="<?php echo $dam['name']; ?>" class="files">
				   <span class="icon file f-<?php echo $thisext; ?><?php echo $extraclasses; ?>">
				   <?php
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
			   <span class="name"><?php echo $dam['name']; ?></span> 
			   
                </a>
                
         </li>
			   
		<?php
			}
		}
	}
	if(EMPTY($assets))
	{
	?>
		<div class="nothingfound">
			<div class="nofiles"></div>
			<span>No files here.</span>
		</div>
	<?php
	}
	?>
	
		</ul>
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


		$('.folders a, .breadcrumbs li').click(function( event ) {

  			event.preventDefault();
				thisid = $(this).data('assetid');
				if (!thisid) {
					return false;
				}
				thisfolderid = thisid;
				$.ajax({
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
				gotoFolder(thisid);

			 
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
			
			$('#share-selected-button').click(function(event) {
  				event.preventDefault();
				 confirm('not implemented');
			});
			$('#listviewbutton').click(function(event) {
  				event.preventDefault();
  				$("#rsearchview").val('list');
  				$("#right_search_form").submit();
			});
			$('#iconviewbutton').click(function(event) {
  				event.preventDefault();
  				$("#rsearchview").val('icon');
			});
			
	});
</script>
</div>


<?= $this->fetch('scriptBottom') ?>

