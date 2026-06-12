<div>
<?php
/** /
// what is this for??<div id='athumb'>&nbsp;</div>
/**/
?>
  <ul class='cd-accordion-menu'> 
	 <li><a href="#" data-folderid="bookmarks"><i class="fa fa-bookmark"></i>bookmarks</a></li>
<?php /** /
	echo '<li';
		if(!EMPTY($folders[0]['children'])){ echo ' class="has-children"';}
	echo ' data-folderid="'.$folders[0]['id'].'">';
	echo '<a href="#" data-folderid="'.$folders[0]['id'].'"><i class="fa fa-home"></i>'.$folders[0]['name'].'</a></li>';
	if(!EMPTY($folders[0]['children']))
	{
		foreach($folders[0]['children'] as $folder)
		{
			echo '<li';
				if(!EMPTY($folder['children'])){ echo ' class="has-children"';}
			echo ' data-folderid="'.$folder['id'].'">';
			
			if(!EMPTY($folder['children']))
			{
            echo '<input type="checkbox" name ="group-'.$folder['id'].'" id="group-'.$folder['id'].'">';
            echo '<label for="group-'.$folder['id'].'">';
     		echo '<a href="#" data-folderid="'.$folder['id'].'">'.$folder['name'].'</a></label>';
			echo "<ul>";
				foreach($folder['children'] as $littlefolder)
				{
					echo '<li data-folderid="'.$littlefolder['id'].'"><a href="#" class="folders" data-folderid="'.$littlefolder['id'].'">'.$littlefolder['name'].'</a></li>';
				}
				echo '</ul>';
			}
			else
			{
				echo '<a href="#" class="folders" data-folderid="'.$folder['id'].'">'.$folder['name'].'</a>';
			} 
			echo '</li>';
		}
	}
	//echo pr($folders);
/**/
	echo $printedtreetry; 
	echo "</ul>";
	echo "<hr>";
	echo "  <ul class='cd-accordion-menu'> ";
			echo "<h5>Other User's Folders</h5>";
			echo $printedtreeothers; 
	echo "</ul>";
?> 
<script>
	var viewtype = '<?php echo $viewtype; ?>';
	$( document ).ready(function() { 
	  
	  $("ul.cd-accordion-menu a").click(function(event){
	  		event.preventDefault(); 
	  		var folderid = $(this).data('folderid');
	  		var thisfolderid = folderid;
				  		 
			var checkbox = $("#group-"+thisfolderid);
			if( checkbox.prop('checked') ) 
			{
				checkbox.prop('checked', false); 
				//checkbox.siblings('ul').attr('style', 'display:none;').slideDown(300);
			}
			else
			{
				checkbox.prop('checked', true);
				//checkbox.siblings('ul').attr('style', 'display:block;').slideUp(300);
			}

	  		if(folderid == "bookmarks")
	  		{
		  		var popurl = '/digital-asset-manager/assets/bookmarks/0/'+viewtype+'/';
		  		var butturl = '/digital-asset-manager/assets/north_buttons/0/bookmarks/';
	  		}
	  		else
	  		{
		  		var popurl = '/digital-asset-manager/assets/asset_list/'+viewtype+'/'+folderid+'/<?php echo $selectFuncNum; ?>';
		  		var butturl = '/digital-asset-manager/assets/north_buttons/'+folderid+'/folder/';
		  	}
	  		ajaxPop(popurl, 'filesgohere',[]);
	  		ajaxPop(butturl, 'layoutnorth',[]); 
	  });
	  
	});
</script> <!-- end -->
</div>
