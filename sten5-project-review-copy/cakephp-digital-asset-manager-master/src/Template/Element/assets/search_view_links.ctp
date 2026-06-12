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
			$('#rsearchview').val("list");
			$('#right_search_form').submit();
		});
		$('#smiconviewbutton').click(function(event) {
			event.preventDefault();
			$('#rsearchview').val("sm");
			$('#right_search_form').submit();
		});
		$('#iconviewbutton').click(function(event) {
			event.preventDefault();
			$('#rsearchview').val("icon");
			$('#right_search_form').submit();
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
