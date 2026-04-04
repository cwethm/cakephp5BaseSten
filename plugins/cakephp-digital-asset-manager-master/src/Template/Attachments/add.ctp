<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $attachment
 */ 
 if(!EMPTY($attachment->asset->image_asset))
 {
 	$damfile = $attachment->asset->image_asset;
 	$filetype = "ImageAsset";
 	$thumbname	= 'small';
 }
 ?>
 
<tr>
	<td>
	 <?php
		if(!EMPTY($attachment->asset->image_asset))
		{
			$thumbpath = $this->Image->imageUrl( $attachment->asset->image_asset, 
				'small',
				[ "alt" => $attachment->asset['name'] ]
			);
		}
		elseif(!EMPTY($attachment->asset->media_asset))
		{
		$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $attachment->asset->media_asset['path']);
		$VwithoutExt = $withoutExt.'.cb7ab36c.webm';
		$addextarr = [4=>'png', 5=>'jpg'];
		$addext = $addextarr[$attachment->asset->asset_type_id];
		$IwithoutExt = DS."img".DS.$withoutExt.'.d3fab463.'.$addext;
		$thumbpath = $IwithoutExt;
		}
		elseif(!EMPTY($attachment->asset->file_asset))
		{
			$thumbpath = $this->Dam->damUrl( $attachment->asset->file_asset, 
				'mediathumb'
			);
		}
			if ($this->AuthLink->isAuthorized('/Words/save')) 
			{ 
				echo $this->Form->checkbox('active', 
					array('label'=> false, 
						'class' => 'mediaapprove',
						'data-id' => $attachment->id,
						'data-name' => $attachment->asset->name,
						'data-asset-id' => $attachment->asset->id,
						'data-asset-type' => $attachment->asset->asset_type_id,
						'data-image' => $thumbpath,
						'value'=> $attachment->active,
						'checked'=> $attachment->active,
						'style'=>'width: 55px;'
					 )
				 );
				echo "<div id='approvethisdiv".$attachment->id."'>&nbsp;</div>"; 
		    }
		?>
	</td>
	<td>
	<?php
		echo $this->Html->image( $thumbpath , ['style'=>'width:80px;']);
	?> 
	</td>
	<td><?php echo $attachment->asset->name; ?></td>
	<td><?php echo $attachment->asset->description; ?></td>
	<td><?php
		if($this->AuthLink->isAuthorized('/language-dictionary/Words/delete'))
		{
			echo $this->Form->postButton(__('🗑️Delete'), 
			[
				'plugin' => 'DigitalAssetManager', 
				'controller' => 'Attachments', 
				'action' => 'delete',  
				$attachment->id
			], 
			[
				'confirm' => __('Are you sure you want to delete # {0}?', $attachment->id), 
				'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;'
			]);
		}?>
	</td>
</tr>

<script>
    <?php
	    //echo $updatechecksscript;
	    ?>
	$(document).ready(function() {
		$('.mediaapprove').change(function(event) {
			event.preventDefault();
			var thisid = $(this).data('id');
			var assetid = $(this).data('asset-id');
			var thisname = $(this).data('name');
			var thisimage = $(this).data('image');
			var thistype = $(this).data('asset-type');
			if($(this).val() == 1)
			{
				var thisval = 0;
			}
			else
			{
				var thisval = 1;
				if(thistype == 4)
				{
					$('#choosecoversound').append('<option value="'+assetid+'">'+thisname+'</option>');
				}
				else if(thistype == 6)
				{  
					var oDropdown = $("#choosecoverimg").msDropdown().data("dd");
					oDropdown.add({text:thisname, value:assetid, description:thisname, image:'/img/'+thisimage, className:'', title:thisname});
				}
			}
			approve_media( thisid, thisval, 'approvethisdiv'+thisid);
		});
	}); 
</script>
