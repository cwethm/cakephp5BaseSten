<?php
switch($asset['asset_type_id'])
{	
	case 2;
	case 3;
		echo $this->element('bookmarks/prevs/document_preview_pane'); 
		break;
	case 4;
		echo $this->element('bookmarks/prevs/audio_preview_pane'); 
		break;
	case 5;
		echo $this->element('bookmarks/prevs/video_preview_pane'); 
		break;
	case 6;
		echo $this->element('bookmarks/prevs/image_preview_pane'); 
		break;
	case 14;
		echo $this->element('bookmarks/prevs/scratchpad_preview_pane'); 
		break;
	default: echo $this->element('bookmarks/prevs/file_unknown_pane');
		break;
}
?>

<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
