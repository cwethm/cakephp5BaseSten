		<div id='eastdeetsaccordion'>
			<h3>Basic Information</h3>
				<div>
				
				<div id='viewdeets'>
				<p><h5>name: <?php echo $asset['name']; ?></h5>
				<h5>description:</h5>
				<p><?php echo $asset['description']; ?></p>
				<h5>mimetype:</h5>
				<p><?php echo $asset->image_asset['mime_type']; ?></p>
				</div>
			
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
		</div>
		
		<script>
		
	$(document).ready(function(){	
			
			
	var sampleTags = 	$("#taginputid").val();
 $("#taginputid").tagit({
      availableTags: sampleTags,
     allowSpaces: true,
     placeholderText: 'add tag',
    afterTagAdded: function(event, ui) {
        console.log(ui.tag);
    }
});
});
</script>
