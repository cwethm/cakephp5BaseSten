<?php
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?><div class='topbuttons'> 
	<nav class="navbar navbar-expand-lg navbar-light m-0 p-0" id="navbar-northbuttons-nav" style="display:inline;float:left">
		<?php //echo $this->Html->link(__('Dashboard'), ['controller'=>'Users', 'action'=>'dashboard', 'plugin'=>'Usermgmt'], ['class'=>'navbar-brand']);?>
		
		<div class="navbar-collapse collapse navbar-light m-0 p-0" id="navbar-northbuttons" style='float:left;'> 
			<ul class='navbar-nav um-navbar m-0 p-0' style='display:inline;float:left;'>
			<?php
					echo "<li class='nav-item dropdown' style='float:left;'>".$this->Html->link(__('home'), SITE_URL, array('class'=>'btn', 'data-fileid' => $fileid))."</li>"; 
					if( $this->UserAuth->HP('Assets', 'add', 'DigitalAssetManager') )
					{
					echo "<li class='nav-item dropdown' style='float:left;'>".$this->Html->link(__('new Folder'),  '/digital-asset-manager/assets/add/'.$fileid, array('class'=>'btn', 'data-fileid' => $fileid))."</li>";
					}
					if( $this->UserAuth->HP('Assets', 'flexsave', 'DigitalAssetManager') )
					{
					echo "<li class='nav-item dropdown' style='float:left;'>".$this->Html->link(__('rename'),  '/digital-asset-manager/assets/flexsave' , array('class'=>'btn', 'data-fileid' => $fileid))."</li>";
					}
					if( $this->UserAuth->HP('Assets', 'view', 'DigitalAssetManager') )
					{
					echo "<li class='nav-item dropdown' style='float:left;'>".$this->Html->link(__('folder info'), '/digital-asset-manager/assets/view/'.$fileid, array('class'=>'btn', 'data-fileid' => $fileid))."</li>"; 
					}
			?>
			</ul>
		</div>
		<?php
			echo $this->Form->button('i:bars', ['class'=>'navbar-toggler', 'data-target'=>'#navbar-northbuttons', 'aria-controls'=>'navbarNavDropdown', 'aria-expanded'=>'false', 'aria-label'=>'Toggle navigation',  'data-toggle'=>'collapse' ]);
		?> 
	</nav>  
<h2 style='display:inline;float:right;margin-left:20px;'>Folder: <?php echo $parent['name']; ?></h1>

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

<div id="newfolder<?php echo $fileid; ?>">
	<div class="assets form grid_12">
		<?= $this->Form->create('add', ['id' => 'addnewfolderform'.$fileid]) ?>
		<fieldset>
		    <legend><?= __('Add Asset') ?></legend>
		    <?php
	 	        echo $this->Form->hidden('parent_id', ['id' => 'newfolderpidfield', 'value' => $fileid]);
		        echo $this->Form->hidden('asset_type_id', ['value' => 10]);
		        echo $this->Form->control('name', ['id' => 'newFoldernamefield']);
		        echo $this->Form->control('description', ['id' => 'newFolderdescriptionfield']); 
		        echo $this->Form->hidden('user_id', ['value' => $this->User->getId()]);		        
		    ?>
		</fieldset>
		<?= $this->Form->button(__('Submit'), ['style' => 'margin-top:-2000px']) ?>
		<?= $this->Form->end() ?>
	</div>
</div>

<script>
	thisfolderid = <?php echo $fileid; ?>;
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
        "Add Folder": function() { 
        	$('#addnewfolderform<?php echo $fileid; ?>').submit(); 
		    $('#newfolder<?php echo $fileid; ?>').find('form input[name=name]').val('')
		    $('#newfolder<?php echo $fileid; ?>').find('form input[name=description]').val(''); 
        	folderdialog.dialog('close');
        	},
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
		newFolder(myform, thisfolderid, viewtype); 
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
	  		else if(folderaction == 'folder info')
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

