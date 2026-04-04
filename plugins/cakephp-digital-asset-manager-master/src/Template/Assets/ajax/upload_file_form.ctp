<?php
	echo $this->Form->create($fileAsset, [
	 'type' => 'file', 
	 'id' => 'uploadform',
	 'url' => ['action' => 'upload', $containerid, 'file']
	]);
	
	echo "<h5>Upload a File</h5>";

	echo $this->Form->file('file', ['type' => 'file', 'id' => 'filefieldid']);


	// Dam (belongsTo)
	echo $this->Form->hidden('asset_type_id', [ 'value' => '8']);
	echo $this->Form->text('name', ['id'=> 'f_name']);
	echo $this->Form->textarea('description', ['id'=> 'f_desc']);
	echo $this->Form->end();
?>
