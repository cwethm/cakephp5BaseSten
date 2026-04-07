
<div class='ui-widget ui-widget-content ui-corner-all' style='width:208px; min-height:65px;padding:5px;'>
	<div style=" width: 100%; float:left; margin: 5px; border: 2px solid #000; padding: 0; position: relative; z-index: 99;" class="actionbuttons fileaction">

		<?php
		if($this->AuthLink->isAuthorized( ['controller' => 'Assets', 'action' => 'delete', $asset->id] ) )
		{
			echo $this->Html->link(
					"Delete", 
					['controller' => 'Assets', 'action' => 'delete', $asset->id ],
					[
						'id' => 'popupdeetsdelete',
					  'class' => ['btn', 'btn-danger', 'btn-sm', 'fa', 'fa-trash-o', 'fa-lg'],
					  'escape' => false
					]
				);
		}
		?>
		  
		<?php
			echo $this->Html->link(
					"Bookmark", 
					'#',
					[
						'id' => 'bookmarkfiledeetsbutton',
					  'class' => ['btn', 'btn-info', 'btn-sm', 'fa', 'fa-share-alt', 'fa-lg'],
					  'escape' => false
					]
				);
		?>
	  
				  
		<?php
				echo $this->Html->link(
					"Share", 
					'#',
					[
						'id' => 'sharerevealbutton',
					  'class' => ['btn', 'btn-info', 'btn-sm', 'fa', 'fa-share-alt', 'fa-lg'],
					  'escape' => false
					]
				);
		?>
	  
	</div>
	<div id="divshareopts" style="display:none;">
		<?php
			if($this->AuthLink->isAuthorized(['controller' => 'Assets', 'action' => 'edit', $asset->id ]))
			{
				echo $this->Form->create($asset, [
		 			'id' => 'usersharesform',
		 			'url' => ['action' => 'pubLinkToggle', $asset->id]
		 		]);
		 		echo $this->Form->control('share with', ['type' => 'checkbox', 'id' => 'usersharecheck']);
		 		echo "<div id='usersharefield'>";
		 		echo $this->Form->input('privacylevel', ['type' => 'radio', 'id' => 'usershareprivacy', 'options' => [ '0' =>'private',  '5' =>'r/o', '6' => 'read/tag', '7' => 'read/edit']]);
		 		//echo $this->Form->control('shares_users',  [ 'multiple' => 'checkbox', 'options' => $users, 'style' => 'width:100%;']);
		 		echo "</div>";
		 		echo $this->Form->end();
		 		
				echo $this->Form->create($asset, [
		 			'id' => 'quickshareopts',
		 			'url' => ['action' => 'pubLinkToggle', $asset->id]
		 		]);
		 		echo $this->Form->checkbox('Assets.publicklinkcheck', ['type' => 'checkbox', 'id' => 'publiclinkcheck', 'checked'  => $asset->publicklink ]);
		 		echo $this->Form->label('Assets.publicklinkcheck', 'create public link');
		 	
		 		echo "<div id='publinkdiv'>";
		 		echo $this->Form->input('publicklink', ['type' => 'hidden', 'id' => 'publinkischecked', 'value' => $asset->publicklink]);
		 		echo $this->Form->end();
	 		}
	 		else
	 		{
	 				 		echo "<div id='publinkdiv'>";
				echo $this->Form->create($asset, [
		 			'id' => 'quickshareopts',
		 			'url' => ['action' => 'pubLinkToggle', $asset->id]
		 		]);
		 		echo $this->Form->input('publicklink', ['type' => 'hidden', 'id' => 'publinkischecked', 'value' => $asset->publicklink]);
		 		echo $this->Form->end();
	 		}
			echo $this->Form->create($asset, [
	 			'id' => 'emailshareform',
	 			'url' => ['action' => 'pubLinkEmail', $asset->id]
	 		]);
	 		
	 		echo $this->Form->label('link', 'click to copy link', ['class' => 'copylink', 'data-clipboard-target' => '#publinkfield']);
	 		echo $this->Form->text('link', ['id' => 'publinkfield', 'readonly' => 'true', 'class'=>'copylink', 'data-clipboard-target' => '#publinkfield', 'data-placement' => 'left', 'data-toggle' => 'tooltip', 'title' =>'click to copy']);

	 		echo $this->Form->control('sendto', ['type' => 'email', 'id' => 'sendtofield']);
	 				
	 		echo $this->Form->Button('Email Link', ['id'=>'emaillink', 'style' => 'color:#131313;']);
	 		echo $this->Form->end();
	 		echo "</div>";
	 	?>
	</div>

</div>


 <script>
$(document).ready(function(){

	$("a#bookmarkfiledeetsbutton").click( function( event ) {
		event.preventDefault();
		/* */ /*			 
		alert('working on implementing this');
		/**/
		addBookmark(<?= $asset['id'] ?>);
	});
	
	if($("#publinkischecked").val())
	{
				$("#publinkfield").val("<?= $this->Url->Build(['plugin'=>'DigitalAssetManager', 'controller'=>'Assets', 'action' => 'public-view', $asset->id], true) ?>");
	}
	else
	{
		$("#publinkdiv").hide();	
	}
	$("#usersharefield").hide();
	$("#privacylevel-<?php echo $asset->privacylevel; ?>").prop("checked", true);
	$("#divshareopts").hide();
	 $("#publiclinkcheck").click(function(){
		if ($("#publiclinkcheck").is(':checked')) {
				// Show the hidden fields.
				$("#publinkischecked").val('1');
				$("#quickshareopts").submit();
				$("#publinkdiv").show();
				// Populate the input.
				$("#publinkfield").val("<?= $this->Url->Build(['plugin'=>'DigitalAssetManager', 'controller'=>'Assets', 'action' => 'public-view', $asset->id], true) ?>");
			 } else {
				$("#publinkischecked").val('0');
				$("#quickshareopts").submit();
				$("#publinkdiv").hide();
				$("#publinkfield").val("");
			 }
	  });
	 $("#usersharecheck").click(function(){
		if ($("#usersharecheck").is(':checked')) {
				// Show the hidden fields.
				$("#usersharefield").show();
				// Populate the input.
			 } else {
				$("#usersharefield").hide();
			 }
	  });
	  
	  var state = 0;
	 $("#sharerevealbutton").click(function(){
		if (!state) {
				// Show the hidden fields.
				$("#divshareopts").show();
				// Populate the input.
			 	state = !state;
			 } else {
				$("#divshareopts").hide();
			 	state = !state;
			 }
	  });
	  
	$("#quickshareopts").on( "submit", function( event ) {
		event.preventDefault();
		/* */	
		var form = $(this);
		$.ajax({
			type: 'post',
			url: form.attr("action"),
			data: {'publicklink':$("#publinkischecked").val()},
			beforeSend: function(xhr) {
				xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			},
			success: function(response) {
				alert('share status changed');
			},
			error: function(e) {
				console.log(e);
			},
			dataType: 'json',
			global: false
		});

	});
	$("form #emaillink").click(function(){
		event.preventDefault();
		var eform = $(this.form);
		$.ajax({
			type: 'post',
			url: eform.attr("action"),
			data: eform.serialize(),
			beforeSend: function(xhr) {
				xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			},
			success: function(response) {
				alert(response.content);
			},
			error: function(e) {
				console.log(e);
			},
			dataType: 'json',
			global: false
		});

	});
	  
	$("#usersharesform").on( "change", function( event ) {
		event.preventDefault();
		$("#usersharesform").submit();
	});
	$("#usersharesform").on( "submit", function( event ) {
		event.preventDefault();
		/* */	
		var usform = $(this);
		$.ajax({
			type: 'post',
			url: usform.attr("action"),
			data: {'privacylevel':$("input[name=privacylevel]:checked").val()},
			beforeSend: function(xhr) {
				xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			},
			success: function(response) { 
				//alert('share status changed');
			},
			error: function(e) {
				console.log(e);
			},
			dataType: 'json',
			global: false
		});

	});
	
	});
</script>
