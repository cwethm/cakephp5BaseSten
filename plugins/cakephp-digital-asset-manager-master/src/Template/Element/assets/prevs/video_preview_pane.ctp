 <?php
	if(!EMPTY($asset['file_asset']) )
	{		   	
		$damfile = $asset['file_asset'];
	}
	elseif(!EMPTY($asset['media_asset']) )
	{		   	
		$damfile = $asset['media_asset'];
	}
 
	$filetype = 'DamDocument';
	$fsize = $damfile['filesize'];
	$filepath = "/files/".$damfile['path'];
	
		$beforeinsert = preg_replace('/\\.[^.\\s]{3,4}$/', '', $damfile['path']);
		$withinsertExt = $beforeinsert.'.d3fab463.jpg';
	 	$imgurl = $withinsertExt;
		$prevurl = $beforeinsert.'.2b0cb461.webm';
	
	
	$base = log($fsize, 1024);
	$suffixes = array('', 'K', 'M', 'G', 'T');   
	$formattedsize = round(pow(1024, $base - floor($base)), 2) .' '. $suffixes[floor($base)];
?>
  <div class='prevdesc'>		
	<div style='width: 300px; height: 380px; float: left;' class='ui-state-default'>
		<div class='centerImgWrapper'>

	<?php
		  echo $this->Html->media(
		  [$prevurl],
		  ['id' => 'preview-pane-video-player', 'class' => 'video-js', ' data-setup' => '{"poster": "/files/'.$imgurl.'","height" : 380, "width": 300, "controls": true, "autoplay": false}']
		);
	?>	  
	
<?php 
/*
// add this when the preview version is implemented, and only display the image if there's no preduced preview.
		<a href="#" title="" class="iconimage"><?php 
			 echo $this->Html->image($imgurl, ['alt' => 'CakePHP', 'style' => 'width: 275px;']);
		?></a>
/**/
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
			 		 <br>			
			 	</td> 
			 	<td style= 'height: 73px; width: 85px; '>&nbsp;</td> 			
			 	<td style= 'height: 73px; width: 93px; '><brz></td>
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
			 
			
			
		$("#tagformid").on( "submit", function( event ) {
			event.preventDefault();
			/* */
		 	 var tagformElement = document.querySelector("#tagformid");
			 var tagformData = new FormData(tagformElement);
	 
			$.ajax({
			type: 'post',
			url: $("#tagformid").attr('action')+'/<?php echo $asset->id; ?>',

			data: tagformData,
			processData: false,  // tell jQuery not to process the data
			contentType: false,   // tell jQuery not to set contentType
	
			beforeSend: function(){
				 // maybe a little spinny wheel or checkmark later ... 	$(".se-pre-con").fadeIn("slow");
				},
			success: function (result) {
				$(".se-pre-con").fadeOut("slow");
			},
			error: function (response, error) {
				 alert("new folder failed to add");
			},
			dataType: 'json',
			global: false
		}); /**/
	 });
			
	var sampleTags = 	$("#taginputid").val();
 $("#taginputid").tagit({
      availableTags: sampleTags,
     allowSpaces: true,
     placeholderText: 'add tag',
    afterTagAdded: function(event, ui) {
    		$("#tagformid").submit();
        console.log(ui.tag);
    }
});
 
									
	});
	
</script>

<?php
	echo $this->Html->script("//vjs.zencdn.net/6.2.8/video.js");

    echo $this->fetch('script');
?>

