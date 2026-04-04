
	<div id="browser" class="filemanager" style=' background-color: #212121;'><?php
	
	foreach($data['crumbs'] as $crumb)
	{
		// Add at the end of the trail
			if($data['thisdam']->id !== $crumb->id)
			{
				$this->Breadcrumbs->add(
					 $crumb->name,
					 ['controller' => 'dams', 'action' => 'browser', $crumb->id],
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
      	<div style='float:left; margin: 5px; border: 2px solid #000; padding: 5px'>
      	<span style='font-size: 18px;'>view:</span>
      		 <button type="button" class="btn btn-default btn-sm">
				    <span class="glyphicon glyphicon-th"></span>
				  </button>
				  <button type="button" class="btn btn-default btn-sm">
				    <span class="glyphicon glyphicon-th-large"></span> 
				  </button><button type="button" class="btn btn-default btn-sm">
				    <span class="glyphicon glyphicon-th-list"></span>
				  </button>
      	</div>
      	<div style='float:left; margin: 5px; border: 2px solid #000;'>
		     <table>
              <tr class="pagesortfield">
                <td><h4>sort by: </h4></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('id') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('name') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('dam_asset_type_id') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('user_id') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('created') ?></td>
                <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('modified') ?></td>
            </tr>
         </table>
         </div>
      	
      	 <div id='accordwhynot' style='width: 350px; float: right;'>
				<h3>Folder Info</h3>
				<div>
					<p>
						<form method="post" accept-charset="utf-8" id="foldertageast" action="/digital-asset-manager/dams/edit/<?php echo $data['thisdam']->id; ?>">
							<div class="input text">
							<label for="folder_tags">Tags</label>
							<input type="text" name="tags" id="folder_tags" value="<?php echo $data['thisdam']->tags; ?>">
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
		<ul class="data" id="selectopt">
		
		<?php
 	
		if(!EMPTY($data['folders']))
		{
			foreach($data['folders'] as $folder)
			{
				$extraclasses = "";
				if($folder->dam_asset_type['id'] == '12')
				{
					$extraclasses .= " gallery";
				}
				if(!EMPTY($folder->child_dams))
				{
					$extraclasses .= " full";
				}
			?>
				 <li class="folders ui-state-default"  data-assetid="<?php echo $folder['id']; ?>">
					<a href="" data-assetid="<?php echo $folder['id']; ?>" id="folder_a_<?php echo $folder['id']; ?>" title="<?php echo $folder['name']; ?>" class="folders"><span class="icon folder<?php echo $extraclasses; ?>"></span><span class="name"><?php echo $folder['name']; ?></span> <span class="details"><?php echo count($folder['child_dams']); ?> items</span></a>
				</li>
			<?php
			}
		}
		
		if(!EMPTY($data['dams']))
		{
			foreach($data['dams'] as $dam)
			{
				$imgurl = "";
				$extraclasses = "";
		     					   	   
		     		if(!EMPTY($dam['dam_document']['extension']) )
			   	{		   	
						$thisext =  $dam['dam_document']['extension']; 
			   	}
			   	elseif(!EMPTY($dam['image_asset']['extension']) )
			   	{		   	
						$thisext =  $dam['image_asset']['extension']; 
						$extraclasses .= " thumbicon";
						$thisext =  $dam['image_asset']['extension']; 
						$extraclasses .= " thumbicon";
						$thisext =  $dam['image_asset']['extension']; 
						$withinsertExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $dam->dam_image['path']);
						$withinsertExt .= "."."56734103";
						$withinsertExt .= ".".$dam->dam_image['extension'];
					 	$imgurl = "/img/".$withinsertExt;
			   	}
			   	else
			   	{
			   		$thisext = $dam['asset_type']['category'];
			   	} 
			   ?>
			   
			   <li class="files ui-state-default<?php echo $extraclasses; ?>"  data-assetid="<?php echo $dam['id']; ?>"><a href="#" data-assetid='<?php echo $dam['id']; ?>' title="<?php echo $dam['name']; ?>" class="files">
				   <span class="icon file f-<?php echo $thisext; ?><?php echo $extraclasses; ?>">
				   <?php
				   if(!EMPTY($imgurl))
				   {?>
				   	<img alt='thumb' src='<?php echo $imgurl; ?>' style='margin: auto;'>
				   <?php
				   }
					echo  $thisext; 
				?>
			   </span>
			   <span class="name"><?php echo $dam['name']; ?></span> 
			   
                </a>
                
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


 
<script type="text/javascript">
 function sFolderTags()
		{
			var tagindex = [];
			$( ".tagit-label" ).each(function() {
			 tagindex.push($( this ).html() );
			 });
			$.ajax({
				type: 'POST',
				url: '/digital-asset-manager/dams/edit/<?php echo $data['thisdam']->id; ?>',
				data: {'tags':tagindex},
				beforeSend: function(xhr){
					 // maybe a little spinny wheel or checkmark later ... 	 
					 //$(".se-pre-con").fadeIn("slow");
					},
				success: function (result) {
					//$(".se-pre-con").fadeOut("slow");
				},
				error: function (response, error) {
					 alert("new folder failed to add");
				},
				dataType: 'json',
				global: false
			}); /**/
		}
		
		
function fetchImgVersion(thispath, suffhash)
{
	fileExtension = thispath.substring(thispath.lastIndexOf('.')); 
	filenopath = thispath.substr(0, thispath.lastIndexOf('.')) || thispath;
	returnstring = "/img/";
	returnstring += filenopath;
	returnstring += "."+suffhash;
	returnstring += fileExtension;
	return returnstring;
}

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
  			if($(this).hasClass( "breadcrumbs" ) || !$('#selectablebrowsingcheck').prop('checked'))
  			{
				thisid = $(this).data('assetid');
				if (!thisid) {
					return false;
				}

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
			}

			 
		});
		 
		 var	mymimetype = 'unknown';
		 
		$(".files a").click(function(e){
		
				 e.preventDefault();
  			
  			if(!$('#selectablebrowsingcheck').prop('checked'))
  			{
				 var getid = $( this ).data("assetid");
				 $.ajax({url: "/digital-asset-manager/dams/nabone/"+getid+"\/", success: function(result){
				 	  var thisquote = result;
				 	  
							if(thisquote.dam.dam_document != null && thisquote.dam.dam_document != '')
							{
								mymimetype = thisquote.dam.dam_document['mime_type'];
							}
							 
							if(thisquote.dam.dam_image != null && thisquote.dam.dam_image != '')
							{
								mymimetype = thisquote.dam.dam_image['mime_type'];
							}
					  $('#dialogBox div.ui-layout-north').html("<h1>" + thisquote.dam['name'] + "</h1>");
					  dialogLayout.initContent('north');
					   $.ajax({
								type: 'get',
								url: '/digital-asset-manager/dams/fetch_east_pop/'+getid+'/',
								success: function(response) {
									if (response.content) {
									$('#dialogBox div.ui-layout-east').html(response.content);
									}
								},
								error: function(e) {
									$('#dialogBox div.ui-layout-east').html(e.responseText.message);
									console.log(e);
								}
							});
					  dialogLayout.initContent('east');
					  
					  if(thisquote.dam.dam_asset_type['id'] != '1')
					  {
						  $.ajax({
								type: 'get',
								url: '/digital-asset-manager/dams/fetch_preview/'+getid+'/',
								success: function(response) {
									if (response.content) {
									$('#dialogBox div.ui-layout-center').html(response.content);
									}
								},
								error: function(e) {
									$('#dialogBox div.ui-layout-center').html(e.responseText.message);
									console.log(e);
								}
							});
						}
						else
						{
						  $.ajax({
								type: 'get',
								url: '/digital-asset-manager/dams/scratchpad/'+getid+'/',
								success: function(response) {
									if (response.content) {
									$('#dialogBox div.ui-layout-center').html(response.content);
									}
								},
								error: function(e) {
									$('#dialogBox div.ui-layout-center').html(e.responseText.message);
									console.log(e);
								}
							});
						}
					 
					  
					  dialogLayout.initContent('center');
				 }});
				$('#dialogBox').dialog('open'); 
				return false;
		  }
		});
		

$( '.downloadButton ').click(function(){  var href = $('.downloadLink').attr('href');  window.location.href = href; });

});

</script>



<script>		


	$(document).ready(function(){
	
	  
    $( "#accordwhynot" ).accordion({
      collapsible: true,
      heightStyle: "content",
      width: 300,
      active: false
    });
    
			
		$("#folderTagButton").click( "click", function( event ) {
			event.preventDefault();
			/* */			
			sFolderTags();
		});
	
		var sampleTags = 	$("#tags").val();
		$("#folder_tags").tagit({
			availableTags: sampleTags,
		  allowSpaces: true,
		  placeholderText: 'add tag',
		  afterTagRemoved:  function(event, ui) {
		 	  sFolderTags();
			  console.log(ui.tag);
		 },
		 afterTagAdded: function(event, ui) {
		 	  sFolderTags();
			  console.log(ui.tag);
		 }
		});
									
	});
</script>

</div>
