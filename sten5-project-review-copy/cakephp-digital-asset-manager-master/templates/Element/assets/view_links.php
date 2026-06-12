<div style='float:left; height: 50px; margin: 5px; border: 2px solid #000; padding:  10px 5px;'>
	<span style='font-size: 18px;'>view:</span>

	 <a id='iconviewbutton'>
		 <i class="fa fa-th-large"></i>
	  </a>
	 <a id='smiconviewbutton'>
		 <i class="fa fa-th"></i>
	  </a>
		<a id='listviewbutton'>
		 <i class="fa fa-th-list"></i>
	  </a>
		<a id='expandviewbutton'>
		 <i class="fa fa-expand"></i>
	  </a>
</div>

<script>
	$(document).ready(function(){
		$('#listviewbutton').click(function(event) {
			event.preventDefault();
			viewtype = "list";
			gotoFolder('<?php echo $asset['id']; ?>', 'list');
		});
		$('#smiconviewbutton').click(function(event) {
			event.preventDefault();
			viewtype = "sm";
			gotoFolder('<?php echo $asset['id']; ?>', 'sm');
		});
		$('#iconviewbutton').click(function(event) {
			event.preventDefault();
			viewtype = "icon";
			gotoFolder('<?php echo $asset['id']; ?>', 'icon');
		});
		
	$( function() {
    var centerpanestate = true;
    $( "#expandviewbutton" ).on( "click", function() {
      if ( centerpanestate ) {
			myLayout.close('south');
			myLayout.close('east');
			$("#expandviewbutton").children('i').removeClass("fa-expand");
			$("#expandviewbutton").children('i').addClass("fa-compress");
      } else {
			myLayout.open('south');
			myLayout.open('east');
			$("#expandviewbutton").children('i').removeClass("fa-compress");
			$("#expandviewbutton").children('i').addClass("fa-expand");
      }
      centerpanestate = !centerpanestate;
    });
  } );
  
	});
</script>


<?= $this->fetch('scriptBottom') ?>
