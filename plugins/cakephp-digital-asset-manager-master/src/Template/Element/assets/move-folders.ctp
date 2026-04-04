<br>.
<br>.
<br>.
<br>.
<br>.
<br>.
<br>.
<br>.
<div style='display:none;'>
<?php
/** /
// accordion of nested folders with button to move files to
  <ul class='cd-accordion-menu'>  
	<?php
		echo $printedtreetry; 
	?> 
</ul>
<script> /**
	var viewtype = '<?php echo $viewtype; ?>';
	$( document ).ready(function() {
	  
	  $("ul.cd-accordion-menu a").click(function(event){
	  		event.preventDefault();
	  		var folderid = $(this).data('folderid');
	  		var thisfolderid = folderid;
	  		var popurl = '/digital-asset-manager/assets/move_to/'+viewtype+'/'+folderid;
		  	
	  		ajaxPop(popurl, 'filesgohere',[]);
	  		ajaxPop('/digital-asset-manager/assets/north_buttons/'+folderid+'/folder/', 'layoutnorth',[]); 		
	  });
	  
	}); /** /
</script> <!-- end -->
</div>
/**/
?>
