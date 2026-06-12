<div id="browser" class="filemanager">
 <style>
  #sel-table .ui-selecting { background: #FECA40; }
  #sel-table .ui-selected { background: #F39814; color: white; } 
  </style>
<script>
  $( document ).ready(function() {
	$("#sel-table>tbody").selectable({
		filter: 'tr',
		cancel: 'a',
		disabled: true,
		stop: function() {
		var result = $( "#select-result" ).empty();
		$( ".ui-selected", this ).each(function() {
			var index = $( this ).data('assetid');
			result.append( " #" + ( index + 1 ) );
		 });
      }
	});
  });
</script>
	<table class="data table table-striped" id="sel-table">
    <thead> 
		<th>id</th>
		<th>thumb</th>
		<th>name</th>
		<th>description</th>
		<th>modified</th>
		<th>created</th> 
    </thead>
    <tbody>
	<?php
		
		if(!EMPTY($assets))
		{
			//echo pr($assets);
			
			foreach($assets as $dam)
			{
				$imgurl = "";
				$extraclasses = ""; 
		     	if(!EMPTY($dam->file_asset) )
			   	{		   	
						$thisext =  $dam->file_asset['extension']; 
						$damfile = $dam->file_asset;
			   	}
			   	elseif(!EMPTY($dam->image_asset) )
			   	{
					$thisext =  $dam->image_asset['extension'];
					$damfile = $dam->image_asset;
			   	}
			   	elseif(!EMPTY($dam->media_asset) && $dam['asset_type_id'] == 5)
			   	{
					$thisext =  $dam->media_asset['extension'];
					$damfile = $dam->media_asset;
					$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $dam['media_asset']['path']);
					$VwithoutExt = $withoutExt.'.0b5204f7.webm';
 
					$IwithoutExt = DS.'img'.DS.$withoutExt.'.d3fab463.jpg';
					
					if($IwithoutExt!='' && file_exists(WWW_ROOT.$IwithoutExt) && is_file(WWW_ROOT.$IwithoutExt) && is_readable(WWW_ROOT.$IwithoutExt) && filesize(WWW_ROOT.$IwithoutExt)>0)
					{
						$IwithoutExt = $IwithoutExt;
					}
					else
					{
						$IwithoutExt = ROOT.DS."plugins".DS."digital-asset-manager".DS."webroot".DS."img".DS."default.".$thisext.".svg";
						if(file_exists($IwithoutExt) && is_file(ROOT.DS.'plugins'.DS.$IwithoutExt) && is_readable(ROOT.DS.'plugins'.DS.$IwithoutExt) && filesize(ROOT.DS.'plugins'.$IwithoutExt)>0)
						{
							$IwithoutExt = "/digital-asset-manager/img/default.".$thisext.".svg";
						}
						else
						{
							$IwithoutExt = "/digital-asset-manager/img/default.".$thisext.".png";
						}
					}
			   	}
			   	elseif(!EMPTY($dam->media_asset) && $dam['asset_type_id'] == 4)
			   	{
					$thisext =  $dam->media_asset['extension'];
					$damfile = $dam->media_asset;
					$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $dam['media_asset']['path']);
					$VwithoutExt = DS."files".$withoutExt.'.0b5204f7.mp3';
 
					$IwithoutExt = DS.'img'.DS.$withoutExt.'.d3fab463.png';
				}
			   	else
			   	{
			   		$thisext = $dam->AssetType['category'];
			   	}
			   ?>
			   
	<tr class="files" data-assettype="<?php echo $dam['asset_type_id']; ?>" data-assetid="<?php echo $dam['id']; ?>"  data-assettitle="<?php echo $dam['name']; ?>" >
		<td><?php echo $dam['id']; ?></td>
		<td class="ui-state-default">
			<a href="#" data-assettype="<?php echo $dam['asset_type_id']; ?>" data-assetid="<?php echo $dam['id']; ?>"  data-assettitle="<?php echo $dam['name']; ?>" title="<?php echo $dam['name']; ?>" class="files">
			   <span class="icon file f-<?php echo $thisext; ?><?php echo $extraclasses; ?>">
			   <?php
				   if(!EMPTY($dam->image_asset))
				   {
				   	echo $this->Image->display($damfile, 'small', ['extension' => 'jpg']);
				   }
				   elseif(!EMPTY($dam['media_asset']))
				   {
				   		echo $this->Html->image($IwithoutExt, ['alt' => $dam['name'] , 'width' => 60, 'height' => 80]);
				   }
				   elseif(!EMPTY($dam->document_asset))
				   {
				   		echo $this->Dam->display($dam->document_asset, 'thumbnail' , ['extension' => 'png']);
				   }
					echo  $thisext; 
				?>
		  	 </span>
            </a>
		</td>
		<td><?php echo $dam['name']; ?></td>
		<td><?php echo $dam['description']; ?></td>
		<td><?php echo $dam['modifed']; ?></td>
		<td><?php echo $dam['created']; ?></td>
	</tr>
			   <!--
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
			   -->
		<?php
		}
	}
	if(EMPTY($assets) AND EMPTY($folders))
	{
	?>
		<tr class="nothingfound">
			<td class="nofiles">x</td>
			<td>No files here.</td>
		</tr>
	<?php
	}
	?>
    </tbody>
</table>
	
	<div class='clear'>&nbsp;</div>
	<div style='float:left; width:100%; margin: 5px; border: 2px solid #000;'>

	  <table>
		  <tr class="pagenumbernav">
		    <td><h4>pages: </h4></td> 
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->numbers() ?></td>
		  <td style='padding: 5px;'>
				<ul class="pagination" style="margin: 0px;">
					<?= $this->Paginator->first(__('First')) ?>
					<?= $this->Paginator->prev('<i class="fa fa-arrow-left"></i>', ['escape' => false]) ?>
				</ul>
			</td>
		  <td style='padding: 5px;'>
		  </td>
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->counter() ?></td>
		  <td style='padding: 5px;'>
		  </td>
			<td>
				<ul class="pagination" style="margin: 0px;">
					<?= $this->Paginator->next('<i class="fa fa-arrow-right"></i>', ['escape' => false]) ?>
					<?= $this->Paginator->last(__('Last')) ?>
				</ul>
			</td>
			<td>


			</td>
		  </tr>
		</table>
	</div>
<script>
  $( document ).ready(function() {

	$('.files').click(function(event){
		event.preventDefault();
		$('.files').removeClass('ui-selected');
		$(this).toggleClass('ui-selected');
		var fileid = $(this).data('assetid');
		if( $('#multicheckchecker').hasClass('checkedon') )
		{
	  		ajaxPop('/digital-asset-manager/assets/north_buttons/'+fileid+'/multi/', 'layoutnorth',[]);
		}
		else
		{
	  		ajaxPop('/digital-asset-manager/assets/north_buttons/'+fileid+'/file/', 'layoutnorth',[]);
	  	}
	});

	$(".pagenumbernav a").click( function (event) {
	event.preventDefault();
	ajaxPop($(this).attr('href'), 'filesgohere', []);  
	});
	
  });
</script>
</div>
