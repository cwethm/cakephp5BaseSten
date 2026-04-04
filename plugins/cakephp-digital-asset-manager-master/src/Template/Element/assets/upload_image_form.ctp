<?php
	echo $this->Form->create($imageAsset, [
	 'type' => 'file', 
	 'id' => 'uploadform',
	 'url' => ['action' => 'upload', $containerid, 'image']
	]);
	

	echo $this->Form->file('file');
	echo $this->Form->error('file');


	// Dam (belongsTo)
	echo $this->Form->hidden('Assets.asset_type_id', [ 'value' => '6']);
	echo $this->Form->text('Assets.name', ['id'=> 'dam_name']);
	echo $this->Form->textarea('Assets.description', ['id'=> 'dam_desc']);
	echo $this->Form->end();
?>
