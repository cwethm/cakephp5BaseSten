<div>
	<?php
		echo $this->element('assets/view-list-paginate');
	?>
</div>
<div class="filemanager" id="pagination-container">
	<?php
		if(!EMPTY($viewtype) AND $viewtype == 'sm')
		{
			echo $this->element('assets/sm_icon-view');
		}
		elseif(!EMPTY($viewtype) AND $viewtype == 'list')
		{
			echo $this->element('assets/list-view');
		}
		elseif(!EMPTY($viewtype) AND $viewtype == 'icon')
		{
			echo $this->element('assets/icon-view');
		}
		else
		{
			echo $this->element('assets/icon-view');
		}
	?>
</div> 
 <script>
	var thisfolderid = <?php echo $folderid; ?>;
	var viewtype = "<?php echo $viewtype; ?>";
</script>
