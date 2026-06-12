<?php
switch($asset['asset_type_id'])
{	
	case 1;
		echo $this->element('bookmarks/deets/plain_text_deets_pane'); 
		break;
	case 2;
	case 3;
		echo $this->element('bookmarks/deets/document_deets_pane'); 
		break;
	case 4;
		echo $this->element('bookmarks/deets/audio_deets_pane'); 
		break;
	case 5;
		echo $this->element('bookmarks/deets/video_deets_pane'); 
		break;
	case 6;
		echo $this->element('bookmarks/deets/image_deets_pane'); 
		break;
	case 7;
		echo $this->element('bookmarks/deets/archive_deets_pane'); 
		break;
	case 14;
		echo $this->element('bookmarks/deets/scratch_deets_pane'); 
		break;
	case 17;
		echo $this->element('bookmarks/deets/graphics_deets_pane'); 
		break;
	default: echo $this->element('bookmarks/deets/deets_unknown_pane');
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
	
	
});
</script>
<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
