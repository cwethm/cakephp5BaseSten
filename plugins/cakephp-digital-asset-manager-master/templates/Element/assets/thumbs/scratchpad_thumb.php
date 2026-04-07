		<?php
		$blobtext = $asset['data_blob']['blob_contents'];
				echo $this->Form->create($asset, [
				 'id' => 'editScratchForm',
				 'url' => ['action' => 'edit']
				]);

				// Dam (belongsTo)
				echo $this->Form->hidden('parent_id', ['id'=> 'se_parent', 'value' => $asset['id']]);
				echo $this->Form->hidden('asset_type_id', ['id'=> 'se_type', 'value' => '14']);
				echo $this->Form->input('name', ['id'=> 'se_name', 'style' => 'width: 100%;', 'readonly'=>'readonly']);
				echo $this->Form->textarea('description', ['placeholder' => 'description', 'id'=> 'se_desc', 'style' => 'width: 100%;']);
				echo $this->Form->textarea('DataBlobs.blob_contents', ['id'=> 'escratch_data', 'value' => $blobtext]);
				echo $this->CKEditor->replace('escratch_data');
				echo $this->Form->end();
			?>

