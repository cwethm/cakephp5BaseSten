 <?php
	if(!EMPTY($asset['file_asset']) )
	{		   	
		$damfile = $asset['file_asset'];
	}
	elseif(!EMPTY($asset['media_asset']) )
	{		   	
		$damfile = $asset['media_asset'];
	}
?>
		<div id='eastdeetsaccordion'>
			<h3>Basic Information</h3>
				<div>

						<div id='editdeetslink' style='float: right; position: relative; right: 5px; top: 5px;' id=''>
						<?php
						if($this->AuthLink->isAuthorized( ['controller' => 'Assets', 'action' => 'delete', $asset->id] ) )
							{
								echo $this->Html->link(
									"<i class='fa fa-pencil-square-o' aria-hidden='true'></i>", 
									['controller' => 'Assets', 'action' => 'delete', $asset->id ],
									[
										'id' => 'popupdeetsdelete',
									  'class' => ['btn', 'btn-danger'],
									  'escape' => false
									]
								);
							}
						?>
						</div>
						<div id='viewdeets'>
						<p><h5>name: <?php echo $asset['name']; ?></h5>
				<h5 style='font-size: 9px; line-height: 0.9;'>owner: <?php echo $asset->user['username']; ?></h5>
						<h5>description:</h5>
						<p><?php echo $asset['description']; ?></p>
						<h5>mimetype:</h5>
						<p><?php echo $damfile['mime_type']; ?></p>
						</div>
						<div id='editdeets'>
					<?php 
						echo $this->Form->create($asset, [
							'id' => 'assdeeteditform',
							'url' => ['action' => 'edit']
						]);
						echo $this->Form->input('name');
						echo $this->Form->input('description');
						echo $this->Form->submit('save'); ?>

					<?= $this->Form->end() ?>
					</div>
			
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
 
				<?php echo $this->element('assets/deets/attributions_accordion'); ?>
				
				<h3>exif data</h3>
				<div>
					<p>
						<div class='ui-widget ui-widget-content ui-corner-all' style='width: 208px;'>
						<table class="table table-striped ui-corner-all" style="margin: 4px auto; width: 96%; font-size: 13px; border: 0px;">
						<?php
							echo $this->Html->tableHeaders([
											['field:' => [ 'style' => 'padding: 6px;']],
											['value' => [ 'style' => 'background-color:rgba(77, 77, 77, 0.1);']]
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
													[ h($info['name']), ['class' => 'allbreak']],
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
	$("#editdeets").hide();
	
		$("#editdeetslink > a").click( function( event ) {
			event.preventDefault();
			/* */			
			if($("#editdeetslink > a").html() == '<i class="fa fa-pencil-square-o" aria-hidden="true"></i>')
			{
				$("#viewdeets").hide();
				$("#editdeets").show();
				$("#editdeetslink > a").html('<i class="fa fa-times" aria-hidden="true"></i>');
			}
			else
			{
				$("#editdeets").hide();
				$("#viewdeets").show();
				$("#editdeetslink > a").html('<i class="fa fa-pencil-square-o" aria-hidden="true"></i>');
			}
		}); 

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
