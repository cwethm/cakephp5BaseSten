<div class="card bg-primary">
<?php
	echo $this->Form->create($lexicalEntry->sense, ['url'=>['controller'=>'Senses', 'action'=>'edit', $lexicalEntry->sense->id], 'id'=>'editcovermediacard']);
?>
  <div class="card-header text-white py-0"><h5 class="p-2">cover media <span class='wordsaveddiv'></span></h5></div>
  <div class="card-body p-2"> 
  <div class="bg-light p-3">
   
	<!-- <form>
	<div class="input-group mb-3">
	  <div class="input-group-prepend">
		<span class="input-group-text">sense name</span>
	  </div>
	  <input type="text" class="form-control" placeholder="Sense">
	</div>  
	<div class="form-group">
	  <label for="definition">Definition:</label>
	  <textarea class="form-control" rows="5" id="definition"></textarea>
	</div>
	
	--> 
	<div class="input-group mb-3">
	  <div class="input-group-prepend">
		<span class="input-group-text">Cover Image</span>
	  </div>
		<?php
		/** /
		echo "<select name='coverimg' id='choosecoverimg'>";
			echo "<option data-description='choose a new cover image' value=''>No Cover Image</option>";
		/**/
				$coverimgoptions = [];
				$selectedimg = null;
			if(!EMPTY($lexicalEntry->images))
			{
				foreach($lexicalEntry->images as $asset)
				{ 
					if(!EMPTY($asset->image_asset) AND $asset->_joinData['active'])
					{
						$thisoption = ['value'=>$asset->id, 'text'=>$asset->name, 'data-content'=>'<img src="/img/'.$this->Image->imageUrl($asset->image_asset, 'small').'" height="45px">'	];
						//$optionadd = "<option value='".$asset->id."' data-image='/img/";
						//$optionadd .=  h($this->Image->imageUrl($asset->image_asset, 'small') );
						//$optionadd .=  "'";
						/** /	if(EMPTY($lexicalEntry->Sense->coverimg) && !EMPTY($lexicalEntry->coverimg) && $lexicalEntry->coverimg == $asset->id)
							{
								$selectedimg = $asset->id;
							}
						/**/
						//$optionadd .=  ">";
						//$optionadd .=  $asset->name;
						//$optionadd .=  "</option>";
						$coverimgoptions[] = $thisoption;
						unset($thisoption);
					}
				} 
			}
			// echo "</select>"; 
			echo $this->Form->select('coverimg', $coverimgoptions, ['class'=>'select-picker', 'id'=>'choosecoverimg', 'empty'=>'choose cover image', 'label'=>false]);
			/**/ 
			/**  s/ 
				echo $this->Image->display( $lexicalEntry->image['image_asset'], 
						'small', 
						[ 
						 'id' => 'coverimgthumb',  
						 'alt'=>'word main image', 'style'=>'height:100px;', 
						 //'onclick'=>'BrowseServer(0, "image", "coverimg")'
						]
					); /**/ 
		?> 
	</div>
	<div class="input-group mb-3">
	  <div class="input-group-prepend">
		<span class="input-group-text">Cover Sound</span>
	  </div>
		
		<?php
		/** /
		echo "<select name='coverimg' id='choosecoverimg'>";
			echo "<option data-description='choose a new cover image' value=''>No Cover Image</option>";
		/**/
				$coversndoptions = [];
				$selectedsnd = null;
			if(!EMPTY($lexicalEntry->sounds))
			{
				foreach($lexicalEntry->sounds as $asset)
				{ 
					$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $asset->media_asset['path']);
					$VwithoutExt = $withoutExt.'.cb7ab36c.webm'; 
					 switch ($asset->asset_type_id) 
					 {
						case 4:
							$addext = 'png';
							break;
						case 5:
							$addext = 'jpg';
							break;
						default:
							$addext = 'png';
							break;
					}
					$IwithoutExt = $withoutExt.'.d3fab463.'.$addext; 
					if(!EMPTY($asset->media_asset) AND $asset->_joinData['active'])
					{
						$thisoption = ['value'=>$asset->id, 'text'=>$asset->name, 'data-content'=>'<img src="/img/'.$IwithoutExt.'" height="45px">'	];
						//$optionadd = "<option value='".$asset->id."' data-image='/img/";
						//$optionadd .=  h($this->Image->imageUrl($asset->image_asset, 'small') );
						//$optionadd .=  "'";
						/** /	if(EMPTY($lexicalEntry->Sense->coverimg) && !EMPTY($lexicalEntry->coverimg) && $lexicalEntry->coverimg == $asset->id)
							{
								$selectedimg = $asset->id;
							}
						/**/
						//$optionadd .=  ">";
						//$optionadd .=  $asset->name;
						//$optionadd .=  "</option>";
						$coversndoptions[] = $thisoption;
						unset($thisoption);
					}
				} 
			}
			// echo "</select>"; 
			echo $this->Form->select('coversnd', $coversndoptions, ['class'=>'select-picker', 'id'=>'choosecoversound', 'empty'=>'choose cover sound', 'label'=>false]);
		?>
	  </div>
 
	
	<?php 
		echo $this->Form->end();
	?>
	</div> 
  </div>
</div>   