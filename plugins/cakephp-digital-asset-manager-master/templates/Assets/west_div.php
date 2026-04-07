
<div id="top-buttons">
	<?php
		if(!EMPTY($divtype) AND $divtype == 'imageedit')
		{
			echo $this->element('assets/west-image-edit');
		}
		else
		{
			echo $this->element('assets/west-folder-list');
		}
	?>
</div>

 
