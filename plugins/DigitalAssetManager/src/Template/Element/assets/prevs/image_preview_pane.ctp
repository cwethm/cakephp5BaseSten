  <?php
    if( !EMPTY($asset->image_asset))
  	 { 
	 	$imgurl = $this->Image->imageUrl($asset['image_asset']);
	 	$filetype = 'ImageAsset';
		$fsize = $asset->image_asset['filesize'];
		$extension = $asset->image_asset['extension'];
		$filepath =  $asset['image_asset']['path'];
  	 }
	 
	  $base = log($fsize, 1024);
	  $suffixes = array('', 'K', 'M', 'G', 'T');   
	  $formattedsize = round(pow(1024, $base - floor($base)), 2) .' '. $suffixes[floor($base)];
	?>

  <div class='prevdesc'>				
	<div style='width: 42%; min-width: 300px; height: 380px; float: left;' class='ui-state-default'>
		<div class='centerImgWrapper'> 

			<a href="/img/<?php echo $this->Image->imageUrl($asset['image_asset'], 'large'); ?>" data-lightbox="popitup">
				<button class='ui-state-default ui-corner-all' title='.ui-icon-arrowthick-2-ne-sw' style='margin: 4px;padding:5px;'> <span class='ui-icon ui-icon-arrowthick-2-ne-sw'></span></button>
				<br style='clear:both;'>
				  <?php
					if($asset['image_asset']['extension'] !== "svg")
					{
						echo $this->Image->display($asset['image_asset'], 'medium', [ 'data-lightbox'=>'popitup']);
					}
					else
					{
						echo $this->Image->display($asset['image_asset']);
					}
				  ?>
			</a> 
		</div>
	  <br style='clear:both;'>
	 </div>					  
		<table style= 'width: 53%; background-color: #454545; height: 290px; border-color: #676767; ' border= '2 '> 
			<thead> 		
				<tr style= 'height: 33px; background-color: #9b9b9b; font-weight: black; '> 			
				<td style= 'height: 33px; width: 221px; text-align: center; '>file information</td> 			
				<td style= 'height: 33px; width: 85px; '>&nbsp;size</td> 			
				<td style= 'height: 33px; width: 93px; '>&nbsp;&nbsp; options</td> 		
				</tr> 	
			</thead> 	
			<tbody> 		
			<tr style='height:72px;'> 			
				<td style= 'height: 72px; width: 221px; '>Original File</td>
				 <td style= 'height: 72px; width: 85px; '><span id='filesizespan'><?php echo $formattedsize; ?></span> </td>
				 <td style='height:72px;width:93px;'> 						
					 <a href= '/files/<?php echo $filepath; ?>' download>
					 	<button type= 'submit '>Download!</button> 
					 </a>
				 </td> 		
			 </tr> 		
			 <tr style='height:73px;'> 			
			 	<td style='height:73px;width:221px;'>
			 		Preview<br>
			 		maximum: 300x300  			
			 	</td> 
			 	<td style='height:73px;width:85px;'>&nbsp; </td> 		 	
			 	<td style='height:73px;width:93px;'>
			 		<a href='<?php
				 	if( !EMPTY($asset->dam_document['extension']) && $asset->dam_document['extension'] == 'pdf' || !EMPTY($asset->dam_document['extension']) && $asset->dam_document['extension'] == 'odt' || !EMPTY($asset->dam_document['extension']) && $asset->dam_document['extension'] == 'ods' || !EMPTY($asset->dam_document['extension']) && $asset->dam_document['extension'] == 'odp')
				 	{
				 		echo "/ViewerJS/#..".$filepath."' target='_blank'" ;
				 	}
				 	  ?> <?php
				 	if($filetype =='ImageAsset' && $extension !== 'ai')
				 	{
				 		echo "/img/".$filepath."' ";
				 	?> data-lightbox='viewitup' <?php } ?>>View</a>
			 	</td>
			 </tr> 		
			 <tr style='height:73px;'> 
				 <td style= 'height: 73px; width: 221px; '>&nbsp;&nbsp;</td>
				 <td style= 'height: 73px; width: 85px; '>&nbsp;</td>
				 <td style= 'height: 73px; width: 93px; '>&nbsp;</td> 		
			 </tr> 
	
	
			 
			 </tbody> 
		 </table>					 
	 </div>

	<div></div>					 
	<br style='clear:both;'>					  
</div>
<script>

	$(document).ready(function(){
	
			$( "#downloadbutt" ).on( "submit", function( event ) {
				event.preventDefault();
				
				$.ajax({
					type: 'post',
					url:  $("#downloadbutt").attr('action'),
 accepts: {
    mycustomtype: 'application/vnd.oasis.opendocument.text,text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8'
  },
					beforeSend: function(xhr){
								
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
							 $(".se-pre-con").fadeIn("slow");
						},
					success: function (result) {
						$(".se-pre-con").fadeOut("slow");
						gotoFolder(folderid);    
					},
					error: function (response, error) {
						 alert("new folder failed to add");
					},
					dataType: 'json',
					global: false
				});
				
			 });
			 
			
		
 
									
	});
	
</script>


