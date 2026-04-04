<div class='topbuttons'>
<?php 
			echo $this->AuthLink->link(__('home'), array('controller'=>'pages', 'action'=>'home', 'plugin' => false), array('class'=>'btn', 'data-fileid' => $fileid)); 
		/** /
	if($this->UserAuth->HP('Asset', 'addto')) {
		echo $this->Html->link(__('add to collection'), array('controller'=>'Attachments', 'action'=>'addto', $fileid), array('class'=>'btn', 'id' => 'multiaddtobutton'));
	} /**/ 
		echo $this->AuthLink->link(__('deleteall'), array('controller'=>'Assets', 'action'=>'deleteall', $fileid), array('class'=>'btn', 'id' => 'delselectedbutton')); 
?>
				<span>You've selected:</span> <span id="select-result">none</span>.
				
<script>
$( document ).ready(function() {
	 $( "#delselectedbutton" ).click( "click", function(event) {
	 	event.preventDefault();
		var index = [];
		var errorindex = [];
		$( ".ui-selected" ).each(function() {
		if(!$(this).hasClass( "full" ))
		{
			if($( this ).data( 'assetid' ) )
			{
				index.push($( this ).data( 'assetid' ) );
			}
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
		  	         	$('.ui-selected').remove();
						$( "#selectopt" ).selectable('disable'); 
			  },
		   });
		} 
	 });
	 
	 
	  $(".topbuttons a").click(function(event){
	  		event.preventDefault();
	  		var folderaction = $(this).text(); 
	  		var folderid = $(this).data('fileid');
	  		if(folderaction == 'Upload')
	  		{ 
	  			$('#folbtparentidfield').val(folderid);
 				 folbtuploaddialog.dialog( "open" ); 
		  	}
	  		else if(folderaction == 'home')
	  		{
 				 window.location.href=$(this).attr('href');
		  	}
		  	else if(folderaction == 'info')
			{
				aurl = '/digital-asset-manager/assets/view/'+folderid+'/';
	  			ajaxPop(aurl, 'basicdialogcontent', [] );
 				 $('#basicdialog').dialog( "open" );
		  	}
	  		else if(folderaction == 'new Folder')
	  		{
	  			$('#newfolderpidfield').val(folderid);
 				 $('#newFolderdialog').dialog( "open" );
		  	}
		  	else
		  	{
	  			alert('you clicked '+ folderid+'\nunfortunately, its not implemented');
	  		}
	  });
 }); 
</script>
</div>

