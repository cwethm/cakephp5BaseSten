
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


<script>
	$(document).ready(function(){
		$("#uploadform").submit( function(event){
			event.preventDefault(); 
      		var formData = new FormData($(this)[0]);
			var addy = $(this).attr('action');
			$.ajax({
				   url : addy,
				   type : 'POST',
				   data : formData,
				   processData: false,  // tell jQuery not to process the data
				   contentType: false,  // tell jQuery not to set contentType
				   success : function(data) {
					   console.log(data);
				   }
			});
		});
	});
</script>


<div id="moveAssetDialog">
	<?php echo $this->element('assets/move-folders'); ?>
</div>

