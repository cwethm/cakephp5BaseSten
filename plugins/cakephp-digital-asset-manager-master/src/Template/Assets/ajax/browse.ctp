<?php
	if($asset['asset_type_id'] == '11' OR $viewtype == 'gal')
	{
		echo $this->element('assets/galleryview');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'sm')
	{
		echo $this->element('assets/sm_iconview');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'list')
	{
		echo $this->element('assets/listview');
	}
	elseif(!EMPTY($viewtype) AND $viewtype == 'icon')
	{
		echo $this->element('assets/iconview');
	}
	else
	{
		echo $this->element('assets/iconview');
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
