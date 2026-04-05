  <?php
 
	 	$filetype = 'DamDocument';
		$fsize = $asset->file_asset['filesize'];
		$fsize = $asset->file_asset['filesize'];
		$filepath = "/files/".$asset->file_asset['path'];
	   $base = log($fsize, 1024);
	   $suffixes = array('', 'K', 'M', 'G', 'T');   
	   $formattedsize = round(pow(1024, $base - floor($base)), 2) .' '. $suffixes[floor($base)];
	?>

  <div class='prevdesc'>		
	<div style='width: 300px; height: 380px; float: left;' class='ui-state-default'>
		<div class='centerImgWrapper'>
		
		<?php

			switch ($asset->file_asset['extension'])
			{
				 case 'odt';
				 case 'odp';
				 case 'pdf';
				 case 'ods';
					  {?>	 
							<br style='clear:both;'>
							<iframe src = "/ViewerJS/#..<?php echo $filepath; ?>" width='300' height='300' allowfullscreen webkitallowfullscreen></iframe>
					  <?php
					  }
					  break;
				 default;
					  echo $this->Html->image('default.png', ['alt' => 'CakePHP']);
					  break;
			 }
		?>
		
		
		</div>
	  <br style='clear:both;'>
	 </div>					  
	<div style='width: 300px; float:left; margin:10px;'><?php echo $asset['description']; ?>
		<table style= 'width: 400px; background-color: #454545; height: 290px; border-color: #676767; ' border= '2 '> 
			<thead> 		
				<tr style= 'height: 33px; background-color: #9b9b9b; font-weight: black; '> 			
				<td style= 'height: 33px; width: 221px; text-align: center; '>file information</td> 			
				<td style= 'height: 33px; width: 85px; '>&nbsp;size</td> 			
				<td style= 'height: 33px; width: 93px; '>&nbsp;&nbsp; options</td> 		
				</tr> 	
			</thead> 	
			<tbody> 		
			<tr style= 'height: 72px; '> 			
				<td style= 'height: 72px; width: 221px; '>Original File</td>
				 <td style= 'height: 72px; width: 85px; '><span id='filesizespan'><?php echo $formattedsize; ?></span> </td>
				 <td style= 'height: 72px; width: 93px; '> 						
				 <a href= '<?php echo $filepath; ?>' download>
				 	<button type= 'submit '>Download!</button> 
				 </a>
				 	</td> 		
			 </tr> 		
			 <tr style= 'height: 73px; '> 			
			 	<td style= 'height: 73px; width: 221px; '>
			 		Preview<br>			
			 	</td> 
			 	<td style= 'height: 73px; width: 85px; '>&nbsp;</td> 			
			 	<td style= 'height: 73px; width: 93px; '><a href='<?php
			 	if($asset->file_asset['extension'] == 'pdf' ||$asset->file_asset['extension'] == 'odt' ||$asset->file_asset['extension'] == 'ods' ||$asset->file_asset['extension'] == 'odp')
			 	{
			 		echo "/ViewerJS/#..".$filepath."' target='_blank'" ;
			 	}
			 	  ?> <?php
			 	if($filetype =='DamImage')
			 	{
			 		echo $filepath."' ";
			 	?> data-lightbox='viewitup' <?php } ?>>View</a></td>
			 </tr> 		
			 <tr style= 'height: 73px; '> 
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


