<?
?>
<div class="assets form grid_12">
    <?php
		echo $this->Form->create('AssetImage', array(
			'url' => array('action' => 'upload'),
			'type' => 'file',
			'id' => 'uploadform'
		));
	?>
	<fieldset>
    <legend><?= __('Upload Image') ?></legend>
    <?php
		echo $this->Form->hidden('parent_id', array( 'id' => 'parentidfield', 'value' => $pid));
		echo $this->Form->input('name', array('id' => 'uploadnamefield') );
		echo $this->Form->input('description', array('id' => 'uploaddescriptionfield') );

		echo $this->Form->file('file');
		echo $this->Form->error('file');

		//echo $this->Form->submit('upload');
	?>
	</fieldset> 
</div><div class="clear"></div>
 
