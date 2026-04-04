
<div class="" id="top-buttons">
	<?php
		if(!EMPTY($buttontype) AND $buttontype == 'folder')
		{
			echo $this->element('assets/folder-buttons');
		}
		elseif(!EMPTY($buttontype) AND $buttontype == 'file')
		{
			echo $this->element('assets/file-buttons');
		}
		elseif(!EMPTY($buttontype) AND $buttontype == 'multi')
		{
			echo $this->element('assets/multi-buttons');
		}
		elseif(!EMPTY($buttontype) AND $buttontype == 'edit')
		{
			echo $this->element('assets/edit-buttons-view');
		}
		else
		{
			echo $this->element('assets/folder-buttons');
		}
	?> 
</div>
