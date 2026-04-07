<?php
/**
  * @var \App\View\AppView $this
  */
?>
<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $asset->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $asset->id)]
            )
        ?></li>
        <li><?= $this->Html->link(__('List Assets'), ['action' => 'index']) ?></li>
    </ul>
</nav>
<div class="assets form large-9 medium-8 columns content">
    <?= $this->Form->create($asset) ?>
    <fieldset>
        <legend><?= __('Edit Asset') ?></legend>
        <?php
            //echo $this->Form->input('parent_id', ['options' => $parentAssets, 'empty' => true]);
            //echo $this->Form->input('slug');
            //echo $this->Form->input('tag_count');
           // echo $this->Form->input('user_id');
           // echo $this->Form->input('name');
           ?>
            <?php
            echo $this->Form->input('description');
            ?>
            <h3> AssetType: <?php echo $asset['asset_type']['name']; ?> </h3>
            
			<div class="input text">
			<label for="tag_tags">Tags</label>
			<input type="text" name="tags" id="tag_tags" value="<?php echo $asset['tags']; ?>">
			</div>
			<div class="submit">
			<button id='addTagButton'>add tag</button>
			</div>

<?php
           // echo $this->Form->input('collected_assets._ids', ['options' => $collectedAssets]);
           // echo $this->Form->input('meta_infos._ids', ['options' => $metaInfos]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>


<script>		
function saveTags()
{
   var tagindex = [];
	$( ".tagit-label" ).each(function() {
    tagindex.push($( this ).html() );
    });
	$.ajax({
		type: 'POST',
		url: '/digital-asset-manager/assets/edit/<?php echo $asset['id']; ?>',
		data: {'tags':tagindex},
		beforeSend: function(xhr){
			 // maybe a little spinny wheel or checkmark later ... 	 
			 //$(".se-pre-con").fadeIn("slow");
			},
		success: function (result) {
			//$(".se-pre-con").fadeOut("slow");
		},
		error: function (response, error) {
			 alert("new folder failed to add");
		},
		dataType: 'json',
		global: false
	}); /**/
}
$("#medialisteditmodal").submit(function(e)e)
{
	var form = $("#medialisteditmodal");
	var formData = form.serialize();
	$.ajax({
		type: 'POST',
		url: '/digital-asset-manager/assets/edit/<?php echo $asset['id']; ?>',
		data: formData,
		beforeSend: function(xhr){
			 // maybe a little spinny wheel or checkmark later ... 	 
			 //$(".se-pre-con").fadeIn("slow");
			},
		success: function (result) {
			//$(".se-pre-con").fadeOut("slow");
		},
		error: function (response, error) {
			 alert("new folder failed to add");
		},
		dataType: 'json',
		global: false
	}); /**/
}

	$(document).ready(function(){
		var sampleTags = 	$("#tags").val();
		$("#tag_tags").tagit({
			availableTags: sampleTags,
		  allowSpaces: true,
		  placeholderText: 'add tag',
		  afterTagRemoved:  function(event, ui) {
		 	  saveTags();
			  console.log(ui.tag);
		 },
		 afterTagAdded: function(event, ui) {
		 	  saveTags();
			  console.log(ui.tag);
		 }
		});
									
	});
</script>
