<div class='topbuttons'>
<?php
 		echo $this->Html->link(__('home'), SITE_URL, array('class'=>'btn', 'data-fileid' => $fileid));
 		
 		if($this->AuthLink->isAuthorized('/digital-asset-manager/assets/flexsave') )
 		{
			echo $this->Html->link(__('rename'),  '/digital-asset-manager/assets/flexsave' , array('class'=>'btn', 'data-fileid' => $fileid));  
		}
 		if($this->AuthLink->isAuthorized('/digital-asset-manager/assets/view/'.$fileid) )
 		{
			echo $this->Html->link(__('folder info'), '/digital-asset-manager/assets/view/'.$fileid, array('class'=>'btn', 'data-fileid' => $fileid)); 
		}
?>

<h1 style='display:inline;clear:right;margin-left:20px;'>File: <?php echo $parent['name']; ?> - ( type: <?php echo $parent->asset_type['name']; ?> )</h1>

<div id="changename<?php echo $fileid; ?>">
	<div class="assets form grid_12">
		<?= $this->Form->create('flexsave', ['id' => 'renamefolderfield']) ?>
		<fieldset>
		    <legend><?= __('rename Asset') ?></legend>
		    <?php
	 	        echo $this->Form->hidden('id', ['id' => 'renameidfield', 'value' => $fileid]);
		        echo $this->Form->control('name', ['id' => 'renamenamefield']);
		    ?>
		</fieldset>
		<?= $this->Form->button(__('Submit'), ['style' => 'margin-top:-2000px']) ?>
		<?= $this->Form->end() ?>
	</div>
</div>

<script> 
	viewtype = '<?php echo $viewtype; ?>'; 
	
	var renamedialog = $( "#changename<?php echo $fileid; ?>" ).dialog({
      autoOpen: false,
      height: 400,
      width: 350,
      modal: true,
      buttons: {
        "Rename Folder": function() { $('#changename<?php echo $fileid; ?>').find('form').submit(); },
        Cancel: function() {
          renamedialog.dialog( "close" );
        }
      },
      close: function() { 
        $('#changename<?php echo $fileid; ?>').find('form input[name=name]').val('')
      	renamedialog.dialog('close');
      }
    }); 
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
        $('#newfolder<?php echo $fileid; ?>').find('form input[name=name]').val('')
        $('#newfolder<?php echo $fileid; ?>').find('form input[name=description]').val(''); 
      	folderdialog.dialog('close');
      }
    }); 
$( document ).ready(function() {
	
	folderdialog.find('form').on( "submit", function( event ) {
		event.preventDefault();
		myform = new FormData(this);
		newFolder(myform, thisfolderid, viewtype); 
      	folderdialog.dialog('close');
	});
	renamedialog.find('form').on( "submit", function( event ) {
		event.preventDefault();
		myform = new FormData(this);
		newFolder(myform, pid, viewtype); 
      	renamedialog.dialog('close');
	});
});

	$( document ).ready(function() {
	  $(".topbuttons a").click(function(event){
	  		event.preventDefault();
	  		var folderaction = $(this).text(); 
	  		var folderid = $(this).data('fileid'); 
	  		if(folderaction == 'home')
	  		{
 				 window.location.href=$(this).attr('href');
		  	} 
	  		else if(folderaction == 'info')
	  		{
	  			infoPopit(folderid);
		  	}
	  		else if(folderaction == 'new Folder')
	  		{
	  			$('#newfolderpidfield').val(folderid);
 				 folderdialog.dialog( "open" );
		  	}
	  		else if(folderaction == 'rename')
	  		{
	  			$('#renameidfield').val(folderid);
 				 renamedialog.dialog( "open" );
		  	}
		  	else
		  	{
	  			alert('you clicked '+ folderid+'\nunfortunately, its not implemented');
	  		}
	  });
  });
</script>

</div>
