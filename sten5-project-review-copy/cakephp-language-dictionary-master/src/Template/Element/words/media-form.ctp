<?php
/** /
?><div class="formaccordion">
  <h3>Add New Media</h3> 
	<div>
	
		<img src="/img/default.png" id="newdamidfieldthumb" alt="picture" style="height: 100px;" onclick="BrowseServer(0, 'image', 'newdamidfield')">
		<button type="button" id="imagebrowserbutton" onclick="BrowseServer(0, 'image', 'newdamidfield')">File Browser</button>
				
		<?= $this->Form->create('Attachment', ['id' => 'WordMediaAddForm']) ?>
		<fieldset>
			<legend><?= __('Add Attachment') ?></legend>
			<?php
				echo $this->Form->hidden('asset_id', ['id' => 'newdamidfield']);
				echo $this->Form->hidden('model', ['value' =>'Words']);
				echo $this->Form->hidden('foreign_key', ['value'=>$lexicalEntry['id']]);  
				echo $this->Form->hidden('type', ['value' =>'WordMedia']);
			?>
		</fieldset>
		<?= $this->Form->button(__('Submit')) ?>
		<?= $this->Form->end() ?>
		
   </div>
 </div>
 <?php
 /**/
 ?>