<div id='accordwhynot' style='min-width: 320px; max-width: 380px; float: right;'>
	<h3><?php echo $asset['name']; ?>: Folder Info</h3>
	<div>
		<p><h5 style="width:65px;float:right;"><a href="#" id="editthisfolderlink">edit details</a> | <a href="#" id="bookmarkthisfolderlink" class="btn btn-info btn-sm" id='bookmark-selected-button' style="float:left; margin: 5px;"> <i class="fa fa-bookmark" aria-hidden="true"></i>+Bookmark</a></h5>
		<h4 class="hidefolderinfo">description:</h4>
		<p class="hidefolderinfo"><?php echo $asset['description']; ?></p>
			<form method="post" accept-charset="utf-8" id="foldertageast" action="/digital-asset-manager/assets/edit/<?php echo $asset['id']; ?>">
				<input type='hidden' name="Assets[parent_id]" value="<?php echo $asset['parent_id']; ?>">
				<label for="Assets[name]" class="hideedits" style="display: none;">name</label>
				<input type='text' name="Assets[name]" value="<?php echo $asset['name']; ?>" style="display: none;" class="hideedits">
			
				<label for="Assets[description]" class="hideedits" style="display: none;">description</label>
				<textarea name="Assets[description]" style="display: none;" class="hideedits"><?php echo $asset['description']; ?></textarea>
				<div class="input text">
				<label for="folder_tags">Tags</label>
				<input type="text" name="tags" id="folder_tags" value="<?php echo $asset['tags']; ?>">
				</div>
				<div class="submit">
				<button id='' class='ui-button'>save</button>
				</div>
			</form>	
		</p>
	</div>
</div>
<script>
$(document).ready(function() {
	$( "#accordwhynot" ).accordion({
		collapsible: true,
		heightStyle: "content",
		width: 300,
		active: false
	});
	$("a#editthisfolderlink").click( function( event ) {
		event.preventDefault();
		/* */			
		if($("a#editthisfolderlink").text() == "edit details")
		{
			$(".hideedits").css("display", "block");
			$(".hidefolderinfo").css("display", "none");
			$("a#editthisfolderlink").text("view details");
		}
		else
		{
			$(".hideedits").css("display", "none");
			$(".hidefolderinfo").css("display", "block");
			$("a#editthisfolderlink").text("edit details");
		}
	});
	$("a#bookmarkthisfolderlink").click( function( event ) {
		event.preventDefault();
		/* */ /*			 
		alert('working on implementing this');
		/**/
		addBookmark(<?= $asset['id'] ?>);
	});
	$("#foldertageast").on( "submit", function( event ) {
		event.preventDefault();
		/* */	
		var form = $(this);
		formdata = new FormData(form[0]);
		$.ajax({
			type: 'post',
			url: form.attr("action")+'/',
			data: formdata,
			processData: false,  // tell jQuery not to process the data
			contentType: false,   // tell jQuery not to set contentType
			beforeSend: function(xhr){
			$(".se-pre-con").fadeIn("slow");
			},
			success: function (result) {
				$(".successcheck").fadeIn("slow");
				$(".se-pre-con").fadeOut("slow");
				$(".successcheck").fadeOut("slow");
				gotoFolder(parent_id);
			},
			error: function (result, error) {
				$(".se-pre-con").fadeOut("slow");
			}
		});
	});
	var sampleTags = 	$("#tags").val();
	$("#folder_tags").tagit({
		availableTags: sampleTags,
		allowSpaces: true,
		placeholderText: 'add tag',
		afterTagRemoved:  function(event, ui) {
		sFolderTags();
		console.log(ui.tag);
		},
		afterTagAdded: function(event, ui) {
		sFolderTags();
		}
	});
});
</script>
