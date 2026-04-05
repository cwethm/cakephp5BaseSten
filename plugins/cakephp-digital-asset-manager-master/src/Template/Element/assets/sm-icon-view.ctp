<div id="browser" class="filemanager">
 <style>
  #selectopt .ui-selecting { background: #FECA40; }
  #selectopt .ui-selected { background: #F39814; color: white; }
  #selectopt { list-style-type: none; margin: 0; padding: 0; width: 100%; }
  #selectopt li {  float: left; }
  </style>
  <script>
$( function() {
    $( "#selectopt" ).selectable({
	  disabled: true,
      stop: function() {
        var result = $( "#select-result" ).empty();
        $( ".ui-selected", this ).each(function() {
          var index = $( this ).data('assetid');
          result.append( " #" + ( index + 1 ) );
        });
      }
    });
  } );
  </script>
	<ul class="gallery" id="selectopt">
		<?php
		if(!EMPTY($assets))
		{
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
			 	<li class='files ui-state-default gallerythumb' title='<?= h($dam['name']) ?>' data-assettitle='<?= h($dam['name']) ?>' data-assettype='<?= h($dam['asset_type_id']) ?>' data-assetid='<?php echo $dam['id']; ?>'>
				   <h5 style='color:black;margin-top:1px;margin-bottom:-12px;white-space:nowrap;overflow:hidden;float:left;'><?= $dam['name'] ?></h5>
						<a href='' class='files' data-assetid='<?php echo $dam['id']; ?>'>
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
										echo $this->Dam->display($dam->document_asset, 'small' , ['extension' => 'png']);
									}
									echo  $thisext; 
								?>
							</span>
						</a>
					

				</li>
				<?php
				}
			?>
		<?php
	}
	else
	{
	?>
		<li class="nothingfound">
			<div class="nofiles"></div>
			<span>No files here.</span>
		</li>
	<?php
	}
	?>
	
		</ul>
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
 
<script type="text/javascript"> 
  $( document ).ready(function() {
		$('.files a').click(function(event){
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

