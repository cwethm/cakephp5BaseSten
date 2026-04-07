<div style='float:left; height: 50px; margin: 5px; border: 2px solid #000; padding:  10px 5px;'>
	<span style='font-size: 18px;'>view:</span>

	 <a id='iconviewbutton'>
		 <i class="fa fa-th-large"></i>
	  </a>
		<a id='listviewbutton'>
		 <i class="fa fa-th-list"></i>
	  </a>
		<a id='expandviewbutton'>
		 <i class="fa-arrows-alt"></i>
	  </a>
</div>

<script>
	$('#listviewbutton').click(function(event) {
		event.preventDefault();
		gotoFolder('<?php echo $asset['id']; ?>', 'list');
	});
	$('#iconviewbutton').click(function(event) {
		event.preventDefault();
		gotoFolder('<?php echo $asset['id']; ?>', 'icon');
	});
	$('#expandviewbutton').click(function(event) {
		event.preventDefault();
		alert('not yet implemented');
	});
</script>
