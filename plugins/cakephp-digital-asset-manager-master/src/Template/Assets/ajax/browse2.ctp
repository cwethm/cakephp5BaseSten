<?php
	if($asset['asset_type_id'] == '11' OR $viewtype == 'gal')
	{
		echo $this->element('assets/galleryview');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'list')
	{
		echo $this->element('assets/listview');
	}
	else
	{
		echo $this->element('assets/iconview');
	}
?>
<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
