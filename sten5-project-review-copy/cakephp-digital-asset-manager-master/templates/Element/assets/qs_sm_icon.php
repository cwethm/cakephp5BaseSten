<div id="browser" class="filemanager">
	<?php
	

				$this->Breadcrumbs->add(
					 'home',
					 ['controller' => 'assets', 'action' => 'browser', $homefolder->id],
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
		<ul class="gallery" id="selectopt">
		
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
				   <h5 style='color:black;margin-top:1px;margin-bottom:-12px;white-space:nowrap;overflow:hidden;float:left;'><?= $dam['name'] ?></h5>
						<div class="smiconImgWrapper">
							<a href="" class="listfolders folders" data-assetid="<?php echo $dam['id']; ?>">
								<br style='clear:both;'>		      <span style="position: relative; z-index: 99; top: 23px; left: 23px;"><?= count($dam['child_assets']) ?> items</span>
								<span class="icon folder<?php echo $extraclasses; ?>"></span>
							</a>
						</div>

					</li>
				<?php
				}
				else
				{
					/**/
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
				  	 	$thisext = $dam['asset_type']['name'];
				  	 	$imgurl = '/img/defaults/'. $dam['asset_type']['name'].'.png';
				  	 }
			{
				/**/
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
			 	<li class='files ui-state-default gallerythumb' title='<?= h($dam['name']) ?>' data-assettitle='<?= h($dam['name']) ?>' data-assettype='<?= h($dam['asset_type_id']) ?>' data-assetid='<?php echo $dam['id']; ?>'>
				   <h5 style='color:black;margin-top:1px;margin-bottom:-12px;white-space:nowrap;overflow:hidden;float:left;'><?= $dam['name'] ?></h5>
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
					

				</li>
			  	
				<?php
			}
		}
				}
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

