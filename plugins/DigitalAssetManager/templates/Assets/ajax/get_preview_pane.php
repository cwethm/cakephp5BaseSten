<?php
switch($asset['asset_type_id'])
{	
	case 2;
	case 3;
		echo $this->element('assets/prevs/document_preview_pane'); 
		break;
	case 4;
		echo $this->element('assets/prevs/audio_preview_pane'); 
		break;
	case 5;
		echo $this->element('assets/prevs/video_preview_pane'); 
		break;
	case 6;
		echo $this->element('assets/prevs/image_preview_pane'); 
		break;
	case 14;
		echo $this->element('assets/prevs/scratchpad_preview_pane'); 
		break;
	case 17;
		echo $this->element('assets/prevs/graphics_preview_pane'); 
		break;
	default: echo $this->element('assets/prevs/file_unknown_pane');
		break;
}
?>

<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
