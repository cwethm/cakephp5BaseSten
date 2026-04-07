<?php
	echo $this->Form->create('Asset', [
	 'id' => 'uploadform',
	 'url' => ['action' => 'add']
	]);
	
	echo "<h5>Add a Folder or Collection</h5>";

	// Dam (belongsTo)
	echo $this->Form->hidden('Assets.parent_id', ['value' => $containerid]);
	echo $this->Form->input('Assets.asset_type_id');
	echo $this->Form->text('Assets.name', ['id'=> 'f_name']);
	echo $this->Form->textarea('Assets.description', ['id'=> 'f_desc']);
	echo $this->Form->end();
?>
