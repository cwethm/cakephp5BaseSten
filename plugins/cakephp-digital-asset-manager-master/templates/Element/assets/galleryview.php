<?php
	
	foreach($crumbs as $crumb)
	{
		// Add at the end of the trail
			if($asset['id'] !== $crumb->id)
			{
				$this->Breadcrumbs->add(
					 $crumb->name,
					 ['controller' => 'assets', 'action' => 'browse', $crumb->id],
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
	<div id="browser" class="filemanager">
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
      	<div style='float:left; margin: 5px; border: 2px solid #000; padding: 5px'>
      	<span style='font-size: 18px;'>view:</span>
				  <button type="button" class="btn btn-default btn-sm" id='iconviewbutton'>
				    <span class="glyphicon glyphicon-th-large"></span> 
				  </button><button type="button" class="btn btn-default btn-sm" id='listviewbutton'>
				    <span class="glyphicon glyphicon-th-list"></span>
				  </button>
      	</div>
      	<div style='float:left; margin: 5px; border: 2px solid #000;'>
		     <table>
              <tr class="pagesortfield">
                <td><h4>sort by: </h4></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('id') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('name') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('asset_type_id') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('user_id') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('created') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('modified') ?></td>
                <td>
                	<button type="button" class="btn btn-default btn-sm" id='refreshthisfolderbutton' style='margin-left: 7px;'>
				 	 		<i class="material-icons">autorenew</i>
				  		</button>
				  </td>
            </tr>
         </table>
         </div>
      	
      	
      	 <div id='accordwhynot' style='width: 350px; float: right;'>
				<h3>Folder Info</h3>
				<div>
					<p>
						<form method="post" accept-charset="utf-8" id="foldertageast" action="/digital-asset-manager/assets/edit/<?php echo $asset['id']; ?>">
							<div class="input text">
							<label for="folder_tags">Tags</label>
							<input type="text" name="tags" id="folder_tags" value="<?php echo $asset['tags']; ?>">
							</div>
							<div class="submit">
							<button id='folderTagButton'>add tag</button>
							</div>
						</form>	
					</p>
				</div>
      	
      	
      </div>
      </div>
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
			?>
			 	<li class='ui-state-default gallerythumb'>
					<div class='centerImgWrapper'>
						<a href='/img/<?php echo $dam['image_asset']['path']; ?>' data-lightbox='popitup'>
							<br style='clear:both;'>
							<img src='<?php echo $imgurl; ?>'>
						</a>
					</div>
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

		 
		$("#refreshthisfolderbutton").click(function( event ) {
  			event.preventDefault();
				gotoFolder(thisfolderid);
		});
		
		 var	mymimetype = 'unknown';

		$('.folders a, .breadcrumbs li').click(function( event ) {

  			event.preventDefault();
  			if($(this).hasClass( "imacrumb" ) || !$('#selectablebrowsingcheck').prop('checked'))
  			{
				thisid = $(this).data('assetid');
				if (!thisid) {
					return false;
				}
				thisfolderid = thisid;
				gotoFolder(thisid);
			}

			 
		});
		
		$('.files, .files a').click(function( event ) {
		  			event.preventDefault();
					var assid = $(this).data('assetid');
					if (!assid) {
						return false;
					}
					myprevdata = damarray[ assid ];
					
					$('#dialogBox div.ui-layout-north').html("<h1>" + myprevdata['name'] + "</h1>");
					dialogLayout.initContent('north');
	
					$("#dialogBox").dialog('open');
			});	  
	  
			$('#listviewbutton').click(function(event) {
  				event.preventDefault();
				gotoAFolder('<?php echo $asset['id']; ?>', 'list', 1);
			});
			$('#iconviewbutton').click(function(event) {
  				event.preventDefault();
				gotoAFolder('<?php echo $asset['id']; ?>', 'icon', 1);
			});
	  
    $( "#accordwhynot" ).accordion({
      collapsible: true,
      heightStyle: "content",
      width: 300,
      active: false
    });
			
									
	});
</script>


