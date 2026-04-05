	 
<script>
	$(document).ready(function () {
  		ajaxPop('/digital-asset-manager/assets/asset_list/<?php echo $viewtype; ?>/<?php echo $asset['id']; ?>/<?php echo $selectFuncNum; ?>', 'filesgohere',[]);
	});
	
	$(window).on("beforeunload", function() { 
	    return $.removeCookie('selectfield'); // => true 
	})

</script>
