<div id="westfolderlistdiv">
					<a href="" class="listfolders btn ui-state-info homefolder" data-assetid="<?= $homefolder->id; ?>" style="width:100%;">
					<h5 style="text-align:center;line-height:1;margin:0 auto 0 auto;padding:0;">Home</h5>      
					<i class="fa fa-home" aria-hidden="true"></i>
					</a>

					<a href="" class="listfolders btn ui-state-error bookmarkfolder" data-assetid="0" style="width:100%;">
					<h5 style="text-align:center;line-height:1;margin:0 auto 0 auto;padding:0;">bookmarks</h5>      
					<i class="fa fa-bookmark" aria-hidden="true"></i>
					</a>
					
	<ul class="gallery">	
	<?php
		if(!EMPTY($folders))
		{
			foreach($folders as $folder)
			{
				$extraclasses = "";
				if($folder->asset_type_id == '11')
				{
					$extraclasses .= " gallery";
				}
				if(!EMPTY($folder['child_assets']))
				{
					$extraclasses .= " full";
				}
			?>
				 <li class="folders ui-state-default<?php echo $extraclasses; ?>"  data-assetid="<?php echo $folder['id']; ?>">
					<div class="smiconImgWrapper">
						<a href="" class="listfolders folders" data-assetid="<?php echo $folder['id']; ?>">
							<br style='clear:both;'>		      <span style="position: relative; z-index: 99; top: 23px; left: 23px;"><?= count($folder['child_assets']) ?> items</span>
							<span class="icon folder<?php echo $extraclasses; ?>"></span>
						</a>
					</div>
					<h5 style='color:black;margin-top:1px;white-space:nowrap;overflow:hidden;'><?= $folder['name'] ?></h5>
				</li>
			<?php
			}
		}
	?>
	</ul>

<script>
$(document).ready(function(){
		$('.folders a').click(function( event ) {
  			event.preventDefault();
  			if($(this).hasClass( "imacrumb" ) || !$('#selectablebrowsingcheck').prop('checked') )
  			{
				thisid = $(this).data('assetid');
				if (!thisid) {
					return false;
				}
				thisfolderid = thisid; 
				gotoFolder(thisid, viewtype);
			}
	});
	
		$('a.homefolder').click(function( event ) {
  			event.preventDefault();
  			if($(this).hasClass( "imacrumb" ) || !$('#selectablebrowsingcheck').prop('checked'))
  			{
				thisid = $(this).data('assetid');
				if (!thisid) {
					return false;
				}
				thisfolderid = thisid; 
				gotoFolder(thisid, viewtype);
			}
	});
	
		$('a.bookmarkfolder').click(function( event ) {
  			event.preventDefault();

				thisid = $(this).data('assetid');
				if (!thisid) {
					thisfolderid = 0;
				}
				else
				{
					thisfolderid = thisid;
				}
				$.ajax({
					type: 'get',
					url: '/digital-asset-manager/assets/bookmarks/'+thisid+'/'+viewtype+'/',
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
				/*
				gotoFolder(thisid, viewtype);
				/**/
	});
});
</script>
</div>

