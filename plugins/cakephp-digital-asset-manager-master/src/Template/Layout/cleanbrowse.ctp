<head lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title>STEN file browser</title>
<?php
	echo $this->Html->css('//maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'); 
	/* Usermgmt Plugin CSS * /
	echo $this->Html->css('/usermgmt/css/umstyle.css?q='.QRDN);
	/* Bootstrap CSS */
	echo $this->Html->css('/plugins/bootstrap/css/bootstrap.css?q='.QRDN);

	echo $this->Html->css("//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css");
	echo $this->Html->css("//cdn.plyr.io/3.0.11/plyr.css");
	echo $this->Html->css('DigitalAssetManager.jquery-ui');  
	echo $this->Html->css('DigitalAssetManager.dialog'); 
	echo $this->Html->css('DigitalAssetManager.scrollbars');   
	echo $this->Html->css('DigitalAssetManager.layout');
	echo $this->Html->css('DigitalAssetManager.jquery.contextMenu');
	echo $this->Html->css('DigitalAssetManager.dropzone');
	echo $this->Html->css('jquery.tagit');
	echo $this->Html->css('DigitalAssetManager.lightbox');
	echo $this->Html->css('//vjs.zencdn.net/6.2.8/video-js.css');
	echo $this->Html->css('DigitalAssetManager.styles');
	
	echo $this->Html->script("DigitalAssetManager.jquery");
	echo $this->Html->script("DigitalAssetManager.jquery-ui");
		/* Bootstrap JS */
		echo $this->Html->script('/plugins/bootstrap/js/bootstrap.min.js?q='.QRDN);
		/* Usermgmt Plugin JS */
		echo $this->Html->script('/usermgmt/js/umscript.js?q='.QRDN);
	echo $this->Html->script("//vjs.zencdn.net/6.2.8/video.js");
	//echo $this->Html->script("//use.fontawesome.com/releases/v5.0.10/js/all.js");
	echo $this->Html->script("tag-it");
 	echo $this->Html->script("DigitalAssetManager.jquery.layout"); 
	echo $this->Html->script("DigitalAssetManager.scriptsjoin");
	echo $this->Html->script("DigitalAssetManager.dropzone");
	echo $this->Html->script("DigitalAssetManager.jquery.cookie");
	echo $this->Html->script("DigitalAssetManager.jquery.contextMenu");
	echo $this->Html->script('https://cdn.jsdelivr.net/npm/js-cookie@3.0.1/dist/js.cookie.min.js', ['crossorigin' => 'anonymous']); 

	$this->Html->script('DigitalAssetManager.jquery', ['block' => 'scriptBottom']);
	$this->Html->script('DigitalAssetManager.jquery-ui', ['block' => 'scriptBottom']);
 	$this->Html->script('DigitalAssetManager.lightbox', ['block' => 'scriptBottom']);
 	$this->Html->script('DigitalAssetManager.jquery.layout', ['block' => 'scriptBottom']);

	echo $this->fetch('css');
	echo $this->fetch('script'); 
	
?>
<script type="text/javascript">
 
	var thisfolderid = 0;
	var viewtype = "icon";
	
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
		,  north__showOverflowOnHover: false
		,  north__closable:	false 
		,	south__size:		190
		,  south__closable:	true 
		,	center__size:		300
		,	center__maxSize:		300 
		,	east__size:		300
		,	east__maxSize:		300 
		, east__togglerClass: "eastToggler"
		, west__togglerClass: "westToggler"
		, east__spacing_closed: 13
		,	east__initClosed:	true
		,  east__closable:	true 
		,  west__closable:	true 
		,	west__maxSize:		290
		,	west__size:		290 
		,	west__resizable:	false 
		,	west__initClosed:	false
		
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
		,	east__size:		350
		,	east__maxSize:		350 
		,	west__size:			'30%' 
		,	west__minSize:		100 
		,	west__maxSize:		300 
		,	applyDefaultStyles:		true // DEBUGGING
		}
	; 
	
	
$(document).ready(function () {
	var myLayout = $('body').layout( pageLayout_settings );
		// dialogBox dialog 
	$("#dialogBox").dialog({
		title:		'Asset Information Dialog'
	,	dialogClass: 'hasmax'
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
	,	close:		function() {
						var oldVideo = document.getElementById('preview-pane-video-player');
						var oldAudio = document.getElementById('preview-pane-audio-player');
						if(oldVideo) { videojs(oldVideo).dispose(); }
						if(oldAudio) { $('#preview-pane-audio-player').remove(); }
					}
	,	resize:		function(){ if (dialogLayout) dialogLayout.resizeAll(); }
	});

	ajaxPop('/digital-asset-manager/assets/north_buttons/0/folder/', 'layoutnorth', []); 
  myLayout.initContent('north');
  
  	ajaxPop('/digital-asset-manager/assets/west_div/folder/', 'layoutwest', []);  
  myLayout.initContent('west');
  
  	ajaxPop('/digital-asset-manager/assets/east_search/icon/', 'layouteast', []);  
  myLayout.initContent('east');
	ajaxPop('/digital-asset-manager/assets/asset_list/'+viewtype+'/'+thisfolderid+'/', 'filesgohere', []);
  myLayout.initContent('center');
  
	ajaxPop('/digital-asset-manager/assets/drop_div', 'southdiv', []);
  myLayout.initContent('south');
  
  

 
    $( "#basicdialog" ).dialog({
      autoOpen: false,
      minHeight: 550,
      minWidth: 650,
      show: {
        effect: "blind",
        duration: 227
      },
      hide: {
        effect: "explode",
        duration: 131
      }
    });
});
</script>
</head>
<body>
<div class="ui-layout-center">
<div class='clear'></div>
	<!-- // /*  */ -->
	<div id="filesgohere"></div> 
	<!-- /**/ // -->
</div>
<div id='layoutnorth' class="ui-layout-north">North</div>
<div id="layouteast" class="ui-layout-east">east</div>
<div id="layoutwest" class="ui-layout-west">West</div>
<div id="southdiv" class="ui-layout-south">South</div>

<div id="page-mask"></div>

<!-- DIALOG BOX w/ INNER-LAYOUT -->
<DIV id="dialogBox"> 

	<div class="ui-layout-center">
		<div id="dialogcenterdiv">Center</div>
	</div>
	<div class="ui-layout-north">
	    <div id="dialognorthdiv">north</div>
	</div>
	<div class="ui-layout-east">
	    <div id="dialogeastdiv">east</div>
	</div>

</DIV> 
<div id='foldbutuploaddialog'>
	<div class="assets form grid_12">
		<?php
			echo $this->Form->create('AssetImage', array(
				'url' => array('action' => 'upload'),
				'type' => 'file',
				'id' => 'folbtuploadform'
			));
		?>
		<fieldset>
		<legend><?= __('Upload File') ?></legend>
		<?php
			echo $this->Form->hidden('parent_id', array( 'id' => 'folbtparentidfield'));
			echo $this->Form->input('name', array('id' => 'folbtuploadnamefield') );
			echo $this->Form->input('description', array('id' => 'folbtuploaddescriptionfield') );

			echo $this->Form->file('file');
			echo $this->Form->error('file');
			echo $this->Form->end();
			//echo $this->Form->submit('upload');
		?>
		</fieldset> 
	</div><div class="clear"></div>
</div>

<script>
	var folbtuploaddialog = $( "#foldbutuploaddialog" ).dialog({
      autoOpen: false,
      height: 400,
      width: 350,
      modal: true,
      buttons: {
        "Upload File": function() { 
        	$('#folbtuploadform').submit();
       	},
        Cancel: function() {
          $( "#foldbutuploaddialog" ).dialog( "close" );
        }
      },
      close: function() { 
		$('#folbtparentidfield').val('');
		$('#folbtuploadnamefield').val('');
		$('#folbtuploaddescriptionfield').val('');
      }
    });
	$( document ).ready(function() {
 
    $('#folbtuploadform').on( "submit", function( event ) {
      event.preventDefault();
	myform = new FormData(this);
      uploadFile(myform);
    });
 });
	 function uploadFile( myform )
	 {
		var folderloc = $('#folbtparentidfield').val();
		$.ajax({
			   url : '/digital-asset-manager/assets/upload',
			   type : 'POST',
			   data : myform,
			   beforeSend: function(xhr) {
						xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
					},
			   processData: false,  // tell jQuery not to process the data
			   contentType: false,  // tell jQuery not to set contentType
			   success : function(data) {
				   //console.log(data); 
			   }
		}).
		done(function() { 
	  		$( "#foldbutuploaddialog" ).dialog( "close" );
	  		ajaxPop('/digital-asset-manager/assets/asset_listjoin/<?php echo $viewtype; ?>/'+folderloc+'/', 'filesgohere',[]);
		});
	 }
</script> 
</body>   
<?php echo $this->fetch('scriptBottom'); ?>
</html>
