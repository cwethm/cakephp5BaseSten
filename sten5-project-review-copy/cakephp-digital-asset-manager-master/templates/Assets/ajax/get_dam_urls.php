<?php
switch($asset->asset_type_id)
{
	case 2;
	case 3;
		echo $this->element('StenUiComponents.assets/thumbs/doc_thumb'); 
		break;
	case 4;
		echo $this->element('StenUiComponents.media/thumbs/audio_thumb'); 
		break;
	case 5;
		echo $this->element('StenUiComponents.media/thumbs/video_thumb'); 
		break;
	case 6;
		echo $this->element('StenUiComponents.media/thumbs/image_thumb'); 
		break;
	case 17;
		echo $this->element('StenUiComponents.media/thumbs/image_thumb'); 
		break;
	case 14;
		echo $this->element('StenUiComponents.media/thumbs/scratchpad_thumb'); 
		break;
	default: echo $this->element('StenUiComponents.media/thumbs/file_thumb');
		break;
}
?>
