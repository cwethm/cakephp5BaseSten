<?php
	// users info from session.
	$session = $this->request->session();
?>

	<?php 
	/*
		if(!EMPTY($thisdam['attachments']))
		{
			foreach($thisdam['attachments'] as $attachment)
			{
				
			}
		}
		/*/
	?>
	<div class="ui-layout-center">
			
		<div class="filemanager" id="pagination-container">
	 		<?php
	 			if($asset['asset_type_id'] == '11' OR $viewtype == 'gal')
	 			{
	 				echo $this->element('assets/galleryview');
	 			}
	 			elseif(!EMPTY($viewtype) AND $viewtype == 'list')
	 			{
	 				echo $this->element('assets/listview');
				}
				else
	 			{
	 				echo $this->element('assets/iconview');
				}
			?>
		</div>
		
	</div>
	<div class="ui-layout-north">
	 
		 <?php
		 	$this->start('topnav');
		 		echo "<div class='grid_12' id='topnav'>	
		 		 			<div class='drop'>	
		 						<ul class='drop_menu'>
		 						";
					echo $this->element('topnav/public');
			  		if(!EMPTY($session->check('Auth.User.username')))
			  		{
						echo "<li>".$this->User->welcome();
						echo "</li>";
			  			echo "<li>". $this->User->logout()."</li>";
			  		}
			  		else
			  		{
			  			 echo "<li>".$this->AuthLink->link('login', '/login')."</li>";
			  		}
			  		
			  		echo "
			  			</ul>
						</div><div class=\"clear\"></div>
					</div>
						";
			$this->end();
			   
		 ?> 
		 <?= $this->fetch('topnav') ?>
	</div>
	<div class="ui-layout-south" id="southernbar">
		<?= $browsercell ?>
	</div>
	<div class="ui-layout-east">
	
		<div id='eastaccordion'>
			<h3>create/upload</h3>
				<div>
				<p> <?php echo $this->element('assets/addcreate'); ?> </p>
				</div>
			<h3>file actions</h3>
				<div>
				<p> <?php echo $this->element('assets/fileactions'); ?> </p>
				</div>
			<h3>Simple Search</h3>
				<div>
				<p> <?php echo $this->element('assets/rightsearch'); ?> </p>
				</div>
		<p id="feedback">
			<span>You've selected:</span> <span id="select-result">none</span>.
		</p>
		</div>

	</div>
	

<!-- DIALOG BOX w/ INNER-LAYOUT -->
<DIV id="dialogBox"> 

	<div class="ui-layout-center">Center
	</div>
	<div class="ui-layout-north">North
	</div>
	<div class="ui-layout-east">
    east
	</div>

</DIV> 

<script>

 function sFolderTags()
		{
			var tagindex = [];
			$( ".tagit-label" ).each(function() {
			 tagindex.push($( this ).html() );
			 });
			 if(tagindex.length == 0)
			 {
				tagindex.push(",");		 
			 }
			$.ajax({
				type: 'POST',
				url: $('#foldertageast').attr('action')+'/',
				data: {'tags':tagindex},
				beforeSend: function(xhr){
					 // maybe a little spinny wheel or checkmark later ... 	 
					 //$(".se-pre-con").fadeIn("slow");
					},
				success: function (result) {
					//$(".se-pre-con").fadeOut("slow");
				},
				error: function (response, error) {
					 alert("new folder failed to add");
				},
				dataType: 'json',
				global: false
			}); /**/
		}
	var
	//	page has a simple layout 
		pageLayout_settings = {
		initClosed:			false
		//	need to re-init the scrollbar whenever the pane resizes
		,	center__resizable:			true
		,	center__slidable:			true
		//	timing issue, so init scrolling AFTER init done (below)
		,	triggerEventsOnLoad:		false
		//	live-resizing on all panes - not required
		,	resizeWhileDragging:		true
		//	avoid re-initing scrollbars repeatedly while: resizeWhileDraggingiconview
		//	sizing is much smoother, but scrollbar.height and text-width don't update until 'done'
		,	triggerEventsWhileDragging:	false
		// enable state-managment for pane-size
		,	useStateCookie:				true
		,	north__size:		50
		,	north__resizable:	false 
		,	east__size:		300
		,	east__maxSize:		300 
		,  east__closable:	true 
		,	west__maxSize:		300 
		,	west__initClosed:	true
		,	south__size:		175
		
		, applyDefaultStyles:	true
		}
	//	dialog-box contains a layout
	,	dialogLayout
	,	dialogLayout_settings = {
			zIndex:				0		// HANDLE BUG IN CHROME - required if using 'modal' (background mask)
		,	resizeWithWindow:	false	// resizes with the dialog, not the window
		,	spacing_open:		6
		,	spacing_closed:		6
		,	north__size:		50
		,	north__resizable:	false 
		,	east__size:		300
		,	east__maxSize:		300 
		,	west__size:			'30%' 
		,	west__minSize:		100 
		,	west__maxSize:		300 
		,	applyDefaultStyles:		true // DEBUGGING
		}
	; 
	
	
	
	$(document).ready(function(){
	
    $('#selectablebrowsingcheck').change(function() {
        $('#selectablebrowsingcheck').val($(this).is(':checked'));
          $( "#selectopt" ).selectable({
				stop: function() {
				  var result = $( "#select-result" ).empty();
				  $( ".ui-selected", this ).each(function() {
				    var index = $( this ).data( 'assetid' );
				    result.append( " #" + ( index  ) );
				  });
				}
			 });
    });

    $('#selectablebrowsingcheck').click(function() {
        if (!$(this).is(':checked')) {
  	         $('#selectopt .ui-selected').removeClass('ui-selected')
            $( "#selectopt" ).selectable('disable');
        }
        else
        {        		
            $( "#selectopt" ).selectable('enable');
        }
    });
	
			 $( "#delselectedbutton" ).click( "click", function() {
				   var index = [];
				   var errorindex = [];
			 		$( ".ui-selected" ).each(function() {
			 		if(!$(this).hasClass( "full" ))
			 		{
			 			index.push($( this ).data( 'assetid' ) );
			 		}
			 		else
			 		{
			 			errorindex.push("this folder is not empty. you cannot delete it: "+$( this ).data( 'assetid' )+'. ' );
			 		}

				  });
				 var confirmMessage = "Would like to delete these assets:" + index +"?";
				  if(errorindex.length > 0)
				  {
				  		confirmMessage += errorindex;
				  }
			if(confirm(confirmMessage) && index.length>0)
			 {
				 $.ajax({
				      type: "post",  
				      url: "/digital-asset-manager/assets/deleteall", // URL to request
				      data: {"id":index, "errors":errorindex},  // Form variables       
						beforeSend: function(xhr) {
							$(".se-pre-con").fadeIn("slow");
						},           
						success: function(response){           
				      },
				      complete: function(response){
					         $('#selectablebrowsingcheck').prop('checked',false);
				  	         $('#selectopt .ui-selected').removeClass('ui-selected');
								$( "#selectopt" ).selectable('disable');
							 $(".se-pre-con").fadeOut("slow");
				            gotoFolder(thisfolderid);            
				      },
				   });
		      }
         
			 });
			   
	 $( ".widget input[type=submit], .widget a, .widget button" ).button();
    
    $( "#eastaccordion" ).accordion({
      collapsible: true,
      heightStyle: "content"
    });
    	 
		// simple page layout
		myLayout = $('body').layout( pageLayout_settings );

		// dialogBox dialog 
		$("#dialogBox").dialog({
			title:		'Dialog Title'
		,	width:		Math.floor($('body').width()  * .70)
		,	height:		Math.floor($('body').height() * .85)
		,	autoOpen:	false
		,	closeOnEsc:	true
		//,	modal:		true
		,	open:		function() {
							if (!dialogLayout)
								// init layout *the first time* dialog opens
								dialogLayout = $("#dialogBox").layout( dialogLayout_settings );
							else
								// just in case - probably not required
								dialogLayout.resizeAll();
						}
		,	resize:		function(){ if (dialogLayout) dialogLayout.resizeAll(); }
		});

 		$( "#dialogBox" ).on( "dialogclose", function( event, ui ) {
			  $('#dialogBox div.ui-layout-north').html('');
			  dialogLayout.initContent('north');
			  $('#dialogBox div.ui-layout-east').html('');
			  	dialogLayout.initContent('east');
			  $('#dialogBox div.ui-layout-center').html('');
				dialogLayout.initContent('center');
		} );
		
		
			
		
 });
 
$(document).ready(function() {
		

		uploaddialog = $( "#upload-add-form" ).dialog({
				autoOpen: false,
				height: 400,
				width: 350,
				modal: true,
				buttons: {
				  "Create a new resource": function(){
				  		$("#uploadform").submit();
				  },
				   Cancel: function() {
				    uploaddialog.dialog( "close" );
				  }
				},
				close: function() {
					$( "#dam_file" ).val('');
					$( "#dam_desc" ).val('');
					$( "#dam_name" ).val('');
				    uploaddialog.dialog( "close" );
				}
			 });
		 addAsset
			 form = uploaddialog.find( "form" ).on( "submit", function( event ) {
				event.preventDefault();
				// store reference to the form
				var $this = $(this);
				// grab the url from the form element
				// prepare the form data to send
				var sendaction = $(this).attr('action')+'/'+thisfolderid+'/ImageAssets';
				var assformData = new FormData(this); 
				addAsset(thisfolderid, assformData, sendaction );
				uploaddialog.dialog( "close" );
			 });
	  
			
			 $( "#create-dam" ).button().on( "click", function(e) {
				 e.preventDefault();
				$( "#dam_parent" ).val(thisfolderid);
		  		 uploaddialog.dialog( "open" );
			 });
			 
	
		addfolderdialog = $( "#add-folder-form" ).dialog({
				autoOpen: false,
				height: 400,
				width: 350,
				modal: true,
				buttons: {
				  "Create a new folder": function(){
				  		$("#addFolderForm").submit();
				  },
				   Cancel: function() {
				    addfolderdialog.dialog( "close" );
				  }
				},
				close: function() {
				$( "#f_desc" ).val('');
				$( "#f_name" ).val('');
				    addfolderdialog.dialog( "close" );
				}
			 });
		 addAsset
			 form = addfolderdialog.find( "form" ).on( "submit", function( event ) {
				event.preventDefault();
				// store reference to the form
				var $this = $(this);
				var sendaction = $(this).attr('action');
				// grab the url from the form element
				// prepare the form data to send
				var assformData = new FormData(this);
				addfolderdialog.dialog( "close" );
				addAsset(thisfolderid, assformData, sendaction );
				
			 });		 		 		
			 
			 $( "#add-folder" ).button().on( "click", function(e) {
				 e.preventDefault();
				$( "#f_parent" ).val(thisfolderid);
				 addfolderdialog.dialog( "open" );
			 });
			 			 		 

		uploadfdialog = $( "#upload-f-form" ).dialog({
				autoOpen: false,
				height: 400,
				width: 350,
				modal: true,
				buttons: {
				  "Create a new resource": function(){
				  		$("#uploadfform").submit();
				  },
				   Cancel: function() {
				    uploadfdialog.dialog( "close" );
				  }
				},
				close: function() {
					$( "#fdam_file" ).val('');
					$( "#fdam_desc" ).val('');
					$( "#fdam_name" ).val('');
				    uploadfdialog.dialog( "close" );
				}
			 });
		 addAsset
			 form = uploadfdialog.find( "form" ).on( "submit", function( event ) {
				event.preventDefault();
				// store reference to the form
				var $this = $(this);
				// grab the url from the form element
				// prepare the form data to send
				var sendaction = $(this).attr('action')+'/'+thisfolderid+'/FileAssets';
				var assformData = new FormData(this); 
				addAsset(thisfolderid, assformData, sendaction );
				uploadfdialog.dialog( "close" );
			 });
	  
			
			 $( "#upload_fass_button" ).button().on( "click", function(e) {
				 e.preventDefault();
				$( "#fdam_parent" ).val(thisfolderid);
		  		 uploadfdialog.dialog( "open" );
			 });
			 
			 	addscratchdialog = $( "#add-scratch-form" ).dialog({
				autoOpen: false,
				height: 650,
				width: 850,
				modal: true,
				buttons: {
				  "Create a new folder": function(){
				  		$("#addScratchForm").submit();
				  },
				   Cancel: function() {
				    addscratchdialog.dialog( "close" );
				  }
				},
				close: function() {
				$( "#s_desc" ).val('');
				$( "#s_name" ).val('');
				$( "#s_blob_contents" ).val('');
				    addscratchdialog.dialog( "close" );
				}
			 });
		 addAsset
			 form = addscratchdialog.find( "form" ).on( "submit", function( event ) {
				event.preventDefault();
				$("textarea#scratch_data").val(CKEDITOR.instances.scratch_data.getData());
				// store reference to the form
				var $this = $(this);
				var sendaction = $(this).attr('action');
				// grab the url from the form element
				// prepare the form data to send
				var assformData = new FormData(this);
				addscratchdialog.dialog( "close" );
				addAsset(thisfolderid, assformData, sendaction );
				
			 });		 		 		
			 
			 $( "#add-scratch-Pad" ).button().on( "click", function(e) {
				 e.preventDefault();
				$( "#s_parent" ).val(thisfolderid);
				 addscratchdialog.dialog( "open" );
			 });
			 
});


</script>
<div id="upload-f-form"  class="ajax-form" title="Add new resource">
    <p class="validateTips">All form fields are required.</p>
	  <div class="form-container" id='uploadformdiv'>
			<?php
				echo $this->Form->create('FileAssets', [
				 'type' => 'file', 
				 'id' => 'uploadfform',
				 'url' => ['action' => 'upload_test']
				]);
	

				echo $this->Form->file('file', ['id'=> 'fdam_file']);


				// Dam (belongsTo)
				echo $this->Form->hidden('Assets.parent_id', ['id'=> 'fdam_parent', 'value' => $asset['id']]);
				echo $this->Form->input('Assets.asset_type_id', [ 'value' => '8']);
				echo $this->Form->text('Assets.name', ['id'=> 'fdam_name']);
				echo $this->Form->textarea('Assets.description', ['id'=> 'fdam_desc']);
				echo $this->Form->end();
			?>
		</div>
</div>
<div id="upload-add-form"  class="ajax-form" title="Add new resource">
    <p class="validateTips">All form fields are required.</p>
	  <div class="form-container" id='uploadformdiv'>
			<?php
				echo $this->Form->create('ImageAssets', [
				 'type' => 'file', 
				 'id' => 'uploadform',
				 'url' => ['action' => 'upload_director']
				]);
	

				echo $this->Form->file('file', ['id'=> 'dam_file']);


				// Dam (belongsTo)
				echo $this->Form->hidden('Assets.parent_id', ['id'=> 'dam_parent', 'value' => $asset['id']]);
				echo $this->Form->text('Assets.name', ['id'=> 'dam_name']);
				echo $this->Form->textarea('Assets.description', ['id'=> 'dam_desc']);
				echo $this->Form->end();
			?>
		</div>
</div>


<div id="add-folder-form"  class="ajax-form" title="Add new resource">
    <p class="validateTips">All form fields are required.</p>
	  <div class="form-container" id='uploadformdiv'>
			<?php
				echo $this->Form->create('Asset', [
				 'id' => 'addFolderForm',
				 'url' => ['action' => 'add']
				]);
	
				echo "<h5>Add a Folder or Collection</h5>";

				// Dam (belongsTo)
				echo $this->Form->hidden('Assets.parent_id', ['id'=> 'f_parent', 'value' => $asset['id']]);
				echo $this->Form->input('Assets.asset_type_id', ['id'=> 'f_type', 'value' => '10', 'options' => ['10'=>'folder', '11' => 'gallery']]);
				echo $this->Form->text('Assets.name', ['id'=> 'f_name']);
				echo $this->Form->textarea('Assets.description', ['id'=> 'f_desc']);
				echo $this->Form->end();
			?>
		</div>
</div>

<div id="add-scratch-form"  class="ajax-form" title="Add new resource">
    <p class="validateTips">All form fields are required.</p>
	  <div class="form-container" id='uploadformdiv'>
			<?php
				echo $this->Form->create('Asset', [
				 'id' => 'addScratchForm',
				 'url' => ['action' => 'addScratch']
				]);

				// Dam (belongsTo)
				echo $this->Form->hidden('parent_id', ['id'=> 's_parent', 'value' => $asset['id']]);
				echo $this->Form->hidden('asset_type_id', ['id'=> 's_type', 'value' => '14']);
				echo $this->Form->input('name', ['id'=> 's_name', 'style' => 'width: 100%;']);
				echo $this->Form->textarea('description', ['placeholder' => 'description', 'id'=> 's_desc', 'style' => 'width: 100%;']);
				echo $this->Form->textarea('DataBlobs.blob_contents', ['id'=> 'scratch_data']);
				echo $this->CKEditor->replace('scratch_data');
				echo $this->Form->end();
			?>
		</div>
</div>
<?php
	echo $this->Html->css('DigitalAssetManager.lightbox'); 
	echo $this->Html->script("DigitalAssetManager.lightbox");
?>


<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
