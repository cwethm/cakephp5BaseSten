<?php
switch($asset['asset_type_id'])
{	
	case 1;
		echo $this->element('assets/deets/plain_text_deets_pane'); 
		break;
	case 2;
	case 3;
		echo $this->element('assets/deets/document_deets_pane'); 
		break;
	case 4;
		echo $this->element('assets/deets/audio_deets_pane'); 
		break;
	case 5;
		echo $this->element('assets/deets/video_deets_pane'); 
		break;
	case 6;
		echo $this->element('assets/deets/image_deets_pane'); 
		break;
	case 7;
		echo $this->element('assets/deets/archive_deets_pane'); 
		break;
	case 14;
		echo $this->element('assets/deets/scratch_deets_pane'); 
		break;
	case 17;
		echo $this->element('assets/deets/graphics_deets_pane'); 
		break;
	default: echo $this->element('assets/deets/deets_unknown_pane');
		break;
}
?>

<script>	
$(document).ready(function() {
	$('#eastdeetsaccordion').accordion({
      collapsible: true,
      heightStyle: "content",
      width: 300
    });
	$('#magicsetType').change(function(){
		$('#magicAssTypeSelectionForm').submit();
	});
	
		$( ".fileaction").find("a" ).on( "click", function(event) {
				event.preventDefault();
				 var confirmMessage = "Would like to delete this assets?";
					var $this = $(this);

				if($(this).attr('href') != "#" || $(this).prop('id') == 'popupdeetsdelete' && confirm(confirmMessage) )
				 {
					$("#dialogBox").dialog('close');
					// store reference to the form
					// grab the url/asset id from the form element
					var sendaction = $(this).attr('href');
				
					 $.ajax({
						   type: "post",  
						   url: sendaction, // URL to request 
							beforeSend: function(xhr) {
								$(".se-pre-con").fadeIn("slow");
							},           
							success: function(response){           
						   },
						   complete: function(response){
								 $(".se-pre-con").fadeOut("slow");
						         gotoFolder(thisfolderid);            
						   },
						});
		      	}
			 });
	
});
</script>
<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
