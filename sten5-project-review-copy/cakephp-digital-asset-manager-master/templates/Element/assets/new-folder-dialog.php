	
<div id="newfolder<?php echo $fileid; ?>">
	<div class="assets form grid_12">
		<?= $this->Form->create('add', ['id' => 'addnewfolderform']) ?>
		<fieldset>
		    <legend><?= __('Add Asset') ?></legend>
		    <?php
	 	        echo $this->Form->hidden('parent_id', ['id' => 'newfolderpidfield', 'value' => $fileid]);
		        echo $this->Form->hidden('asset_type_id', ['value' => 10]);
		        echo $this->Form->control('name', ['id' => 'newFoldernamefield']);
		        echo $this->Form->control('description', ['id' => 'newFolderdescriptionfield']);
		        echo $this->Form->hidden('user_id', ['value' => $this->UserAuth->getUserId()]);
		    ?>
		</fieldset>
		<?= $this->Form->button(__('Submit'), ['style' => 'margin-top:-2000px']) ?>
		<?= $this->Form->end() ?>
	</div>
</div>

<script>
	thisfolderid = <?php echo $fileid; ?>;
	viewtype = '<?php echo $viewtype; ?>';
$(function(){
	var folderdialog = $( "#newfolder<?php echo $fileid; ?>" ).dialog({
      autoOpen: false,
      height: 400,
      width: 350,
      modal: true,
      buttons: {
        "Add Folder": function() { $('#newfolder<?php echo $fileid; ?>').find('form').submit(); },
        Cancel: function() {
          folderdialog.dialog( "close" );
        }
      },
      close: function() { 
        $('#newfolder<?php echo $fileid; ?>').closest('form').find('input[name=name]').val('')
        $('#newfolder<?php echo $fileid; ?>').closest('form').find('input[name=description]').val(''); 
      	folderdialog.dialog('close');
      }
    });
});
$( document ).ready(function() {
	
	folderdialog.find('form').on( "submit", function( event ) {
		event.preventDefault();
		myform = new FormData(this);
		newFolder(myform, folderid, viewtype); 
	});
});
	
</script>
