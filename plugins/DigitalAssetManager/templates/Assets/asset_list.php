<div>
	<?php
		echo $this->element('assets/view-list-paginate');
	?>
</div>
<div>
<?php
foreach($crumbs as $crumbrow)
{
	$this->Breadcrumbs->add(
		$crumbrow->name,
		'#',
		[
			'class' => 'li-crumb', 
			'innerAttrs' => [
				'data-folderid' => $crumbrow->id
			]
		]
	); 
}
echo $this->Breadcrumbs->render(
    ['class' => 'breadcrumb'],
    ['separator' => '<i class="fa fa-angle-right"></i>']
);
?>
</div>
<div class="filemanager" id="pagination-container">
	<?php
		if(!EMPTY($viewtype) AND $viewtype == 'sm')
		{
			echo $this->element('assets/sm-icon-view');
		}
		elseif(!EMPTY($viewtype) AND $viewtype == 'list')
		{
			echo $this->element('assets/list-view');
		}
		elseif(!EMPTY($viewtype) AND $viewtype == 'icon')
		{
			echo $this->element('assets/icon-view');
		}
		else
		{
			echo $this->element('assets/icon-view');
		}
	?>
</div>

<div id="renamebrowsedialog<?php echo $folderid; ?>">
	<div class="assets form grid_12">
		<?= $this->Form->create('flexsave', ['class' => 'renamefolderfield']) ?>
		<fieldset>
		    <legend><?= __('rename Asset') ?></legend>
		    <?php
	 	        echo $this->Form->hidden('id', ['id' => 'renameidbrowsefield', 'value' => 0]);
		        echo $this->Form->control('name', ['id' => 'renamebrowsefield']);
		    ?>
		</fieldset>
		<?= $this->Form->button(__('Submit'), ['style' => 'margin-top:-2000px']) ?>
		<?= $this->Form->end() ?>
	</div>
</div>

<style>
  .cd-accordion-menu .ui-selected { background: #F39814; color: white; }
 </style>
 <script>
 	thisfolderid = <?php echo $folderid; ?>;
	viewtype = '<?php echo $viewtype; ?>'; 
	
	var renamebrowsedialog = $( "#renamebrowsedialog<?php echo $folderid; ?>" ).dialog({
      autoOpen: false,
      height: 400,
      width: 350,
      modal: true,
      buttons: {
        "Rename Folder": function() { $('#renamebrowsedialog<?php echo $folderid; ?>').find('form').submit(); },
        Cancel: function() {
          renamebrowsedialog.dialog( "close" );
        }
      },
      close: function() { 
        $('#renamebrowsedialog<?php echo $folderid; ?>').find('form input[name=name]').val('')
      	renamebrowsedialog.dialog('close');
      }
    }); 
    
        	<?php
        	echo 'var selectfield = ';
        		if(!EMPTY($selectfield))
        		{
        			echo '"'.$selectfield.'";';
        		}
        		else
        		{
        			echo '"selectfield";';
        		}
				echo 'var selectFuncNum = ';
					if(!EMPTY($selectFuncNum))
					{
						echo '"'.$selectFuncNum.'";';
					}
					else
					{
						echo '"selectFuncNum";';
					}
	        	echo 'var filetypecontraint = "';
        		if(!EMPTY($browsetype)) { echo $browsetype; }else{ echo 'all';}
        		echo '";'; 
        	
    			if(EMPTY($thistype)){ $thistype = 'image';}
        	?> 
 
 $(function() {
    $.contextMenu({
        selector: '.files',
        callback: function(key, options) {
		  	
				var clickedfileid  = $( this ).data('assetid');
				var clickedtitle  = $( this ).data('assettitle');
				var clickedfurl  = $( this ).data('asseturl');
				var thumbfurl  = $( this ).find('span img').attr('src');
            var m = "clicked: " + key;
            if(key == 'info')
            {
	  			infoPopit(clickedfileid);
            }
	  		else if(key == 'rename')
	  		{
 				 renamebrowsedialog.dialog( "open" );
		  	}
            else if(key == 'select')
            {
            	setFileField( selectfield, clickedfileid, thumbfurl, 'image', selectFuncNum);
            }
			else if(key == 'delete')
			{		
				if(confirm("are you sure you would like to delete") )
				{
				 $.ajax({
					  type: "post",  
					  url: "/digital-asset-manager/assets/delete/"+clickedfileid, // URL to request
					  data: {"id":clickedfileid},  // Form variables       
						beforeSend: function(xhr) {
							$(".se-pre-con").fadeIn("slow");
						},           
						success: function(response){           
					  },
					  complete: function(response){ 
				  	         	$('.ui-selected').remove(); 
					  },
				   });
				}
			}
            window.console && console.log(m);
        },
        items: {
        	<?php
        	if( !EMPTY($selectfield) AND $selectfield != 'none' )
        		{
        			echo '"select": {name: "select", icon: "fa-check"},';
        		}
        	?>
            "info": {name: "info", icon: "fa-edit"},
            "delete": {name: "Delete", icon: "fa-trash"},
            "rename": {name: "Rename", icon: "fa-i-cursor"}
        },
        events: {
		   show : function(options){
		    	$('.files').removeClass('ui-selected');
		  		$(this).toggleClass('ui-selected');
		  		var fileid = $(this).data('assetid');
	  			$('.renamefolderfield').closest('form').find('input[name=id]').val(fileid);
		  		if( $('#multicheckchecker').hasClass('checkedon') )
		  		{
			  		ajaxPop('/digital-asset-manager/assets/north_buttons/'+fileid+'/multi/', 'layoutnorth',[]);
		  		}
		  		else
		  		{
			  		ajaxPop('/digital-asset-manager/assets/north_buttons/'+fileid+'/file/', 'layoutnorth',[]);
			  	}
		     }
         },
    });

    $('.files a').on('click', function(e){
        console.log('clicked', this);
    })
});


$( document ).ready(function() {
	
	renamebrowsedialog.find('form').on( "submit", function( event ) {
		event.preventDefault();
		myform = new FormData(this);
		newFolder(myform, thisfolderid, viewtype); 
      	renamebrowsedialog.dialog('close');
	}); 
	var accordionsMenu = $('.cd-accordion-menu');

	if( accordionsMenu.length > 0 ) {
		
		accordionsMenu.each(function(){
			var accordion = $(this);
			//detect change in the input[type="checkbox"] value
			accordion.on('change', 'input[type="checkbox"]', function(){
				var checkbox = $(this);
				 
				console.log(checkbox.prop('checked'));
				( checkbox.prop('checked') ) ? checkbox.siblings('ul').attr('style', 'display:none;').slideDown(300) : checkbox.siblings('ul').attr('style', 'display:block;').slideUp(300);
			});
		});
	}
	  $("ul.breadcrumb a").click(function(event){
	  		event.preventDefault(); 
	  		var folderid = $(this).data('folderid');
	  		var thisfolderid = folderid;
				  		  
	  		if(folderid == "bookmarks")
	  		{
		  		var popurl = '/digital-asset-manager/assets/bookmarks/0/'+viewtype+'/';
		  		var butturl = '/digital-asset-manager/assets/north_buttons/0/bookmarks/';
	  		}
	  		else
	  		{
		  		var popurl = '/digital-asset-manager/assets/asset_list/'+viewtype+'/'+folderid+'/<?php echo $selectFuncNum; ?>';
		  		var butturl = '/digital-asset-manager/assets/north_buttons/'+folderid+'/folder/';
		  	}
	  		ajaxPop(popurl, 'filesgohere',[]);
	  		ajaxPop(butturl, 'layoutnorth',[]); 
	  });
	  
});
</script>

