<?php

	$asset = $homefolder;
	
	if($asset['asset_type_id'] == '11' OR $viewtype == 'gal')
	{
		echo $this->element('bookmarks/galleryview');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'sm')
	{
		echo $this->element('bookmarks/sm_bookmarks');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'list')
	{
		echo $this->element('bookmarks/listbookmarks');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'icon')
	{
		echo $this->element('bookmarks/iconbookmarks');
	}
	else
	{
		echo $this->element('bookmarks/iconbookmarks');
	}
?>

<script>
$(document).ready(function(){
	document.getElementById("rsearchview").value = "<?php echo $viewtype; ?>";

});
</script>



<?php 
    echo $this->fetch('css'); 
    echo $this->fetch('script');
?>
<?= $this->fetch('scriptBottom') ?>
