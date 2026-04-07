		<div id='eastdeetsaccordion'>
			<h3>Basic Information</h3>
				<div>
					<p><h5>name: <?php echo $asset['name']; ?></h5>
					<h5 style='font-size: 9px; line-height: 0.9;'>ownser: <?php echo $asset->user['username']; ?></h5>
					<h5>description:</h5>
					<p><?php echo $asset['description']; ?></p>
					<h5>mimetype:</h5>
					<p><?php echo $asset->image_asset['mime_type']; ?></p>
				</div>
			<h3>file actions</h3>
				<div>
					<p> <?php echo $this->element('assets/common_deets_file_actions'); ?> </p>
				</div>
			<h3>Tags</h3>
				<div>
					<p>
					 <?php echo $this->Form->create($asset, [
									'id' => 'tagformid',
									'url' => ['action' => 'edit']
								]);
							echo $this->Form->input('tags', ['id' => 'taginputid']);
							echo $this->Form->submit('add tags'); ?>

						 <?= $this->Form->end() ?>
					</p>
				</div>
			<h3>exif data</h3>
				<div>
					<p>
						<div class='ui-widget ui-widget-content ui-corner-all' style='width: 100%;'>
						<table class="table table-striped ui-corner-all" style="margin: 0px; width: 100%; font-size: 13px; border: 0px;">
						<?php
							echo $this->Html->tableHeaders([
											['field:' => [ 'style' => 'padding: 6px;width:50%;']],
											['value' => [ 'style' => 'background-color:rgba(77, 77, 77, 0.1);width:50%;']]
										]);
							if(!EMPTY($asset->meta_infos))
							{
								foreach($asset->meta_infos as $info)
								{
									if($info['name'] == 'filepath' || $info['name'] == 'uri')
									{
										continue;
									}
									echo $this->Html->tableCells([
												[ 
													[ h($info['section']).'<br>'.h($info['name']), ['class' => 'allbreak']],
													[ h($info['value']), ['class' => 'allbreak', 'style' => 'background-color:rgba(77, 77, 77, 0.1);']],
												]
										]);
								}
							}
						?>
						</table>
						</div>
					</p>
				</div>
		</div>
		
			
		<script>
		
function saveTags() 
{
			/* */
		 	 var tagformElement = document.querySelector("#tagformid");
			 var tagformData = new FormData(tagformElement);
	 
			$.ajax({
			type: 'post',
			url: $("#tagformid").attr('action')+'/<?php echo $asset->id; ?>',

			data: tagformData,
			processData: false,  // tell jQuery not to process the data
			contentType: false,   // tell jQuery not to set contentType
	
			beforeSend: function(){
				 // maybe a little spinny wheel or checkmark later ... 	$(".se-pre-con").fadeIn("slow");
				},
			success: function (result) {
				$(".se-pre-con").fadeOut("slow");
			},
			error: function (response, error) {
				 alert("tags failed to save");
			},
			dataType: 'json',
			global: false
		}); /**/
}
	$(document).ready(function(){
			
	var sampleTags = 	$("#taginputid").val();
	$("#taginputid").tagit({
	  availableTags: sampleTags,
	 allowSpaces: true,
	 placeholderText: 'add tag',
	afterTagAdded: function(event, ui) {
		saveTags();
		console.log(ui.tag);
	},
	afterTagRemoved : function(event, ui) {
			/* save Function or form submit */
			// $("#wordeditformid").submit();
			/**/
		saveTags();
	}
	});
});
</script>
