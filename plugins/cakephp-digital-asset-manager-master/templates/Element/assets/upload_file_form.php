<?php
	echo $this->Form->create('AssetImage', [
	 'type' => 'file', 
	 'id' => 'uploadfform',
	 'url' => ['action' => 'upload', $containerid, 'file']
	]);
	

	echo $this->Form->file('file', ['type' => 'file', 'id' => 'ffilefieldid']);


	// Dam (belongsTo)
	echo $this->Form->hidden('Assets.asset_type_id', [ 'value' => '8']);
	echo $this->Form->text('Assets.name', ['id'=> 'f_name']);
	echo $this->Form->textarea('Assets.description', ['id'=> 'f_desc']);
	echo $this->Form->end();
?>
