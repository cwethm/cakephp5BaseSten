<?php
	echo $this->Form->create($imageAsset, [
	 'type' => 'file', 
	 'id' => 'uploadform',
	 'url' => ['action' => 'upload', $containerid, 'image']
	]);
	
	echo "<h5>Upload an Image</h5>";

	echo $this->Form->file('file', ['type' => 'file', 'id' => 'filefieldid']);


	// Dam (belongsTo)
	echo $this->Form->hidden('asset_type_id', [ 'value' => '6']);
	echo $this->Form->text('name', ['id'=> 'dam_name']);
	echo $this->Form->textarea('description', ['id'=> 'dam_desc']);
	echo $this->Form->end();
?>
