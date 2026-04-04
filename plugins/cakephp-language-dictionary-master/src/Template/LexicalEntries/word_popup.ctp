<?php
			$imgs = [];
			$sounds = [];
			if(!EMPTY($word->assets))
			{
				foreach ($word->assets as $asset)
				{
					if($asset->asset_type_id == 6)
					{
						$imgs[] = $asset;
					}
					elseif($asset->asset_type_id == 4)
					{
						$sounds[] = $asset;
					}
				}
			}
			$taglist = "";
			if(!EMPTY($word->tags))
			{
				$catsNtags = true;
				$taglist .= "<h3 class='shadow-sm border expand'>".__('tags')."</h3>";
				$taglist .= "<div class='shadow-sm border'>";
				$taglist .= "<p>";
				$taglist .= $this->Form->create($word);
				$taglist .= $this->Form->control('tags', ['id'=>'readonlytags', 'readonly'=>'readonly', 'label'=>false]);
				$taglist .= $this->Form->end();
				$taglist .= "</p>";
				$taglist .= "</div>";
			}
			$keywordslist = "";
			if(!EMPTY($word->sense->classification_categories))
			{
				$catsNtags = true;
				$keywordslist .= "<h3 class='shadow-sm border expand'>".__('classification categories')."</h3>";
				$keywordslist .= "<div class='shadow-sm border'>";
				$keywordslist .= "<p>";
				$keywordslist .= $this->Form->create($word->sense);
				$keywordslist .= $this->Form->control('classification_categories', ['id'=>'readonlycategories', 'readonly'=>'readonly', 'label'=>false]);
				$keywordslist .= $this->Form->end();
				$keywordslist .= "</p>";
				$keywordslist .= "</div>";
			}
			$imggallery = "";
			if(count($imgs)>0)
			{
				$imggallery .= "<h3 class='shadow-sm border expand'>".__('Other images')."</h3>";
				$imggallery .= "<div class='shadow-sm border'>";
				$imggallery .= "<p>";
				$imggallery .= "<ul class='galthumbs'>";
				foreach($imgs as $img)
				{
				$imggallery .= "<li><a href='/img/".$img->image_asset['path']."' data-lightbox='word".$word->id."gallery' data-title='".$img->name."'>";
				$imggallery .= $this->Html->image($img->image_asset['path'], ['style'=>'width:23px;']);
				$imggallery .= "</a></li>";
				}
				$imggallery .= "</ul>";
				$imggallery .= "</p>";
				$imggallery .= "</div>";
			}
			$sndgallery = "";
			if(count($sounds)>0)
			{
				$sndgallery .= "<h3 class='shadow-sm border expand'>".__('Other recordings')."</h3>";
				$sndgallery .= "<div class='shadow-sm border'>";
				$sndgallery .= "<p>";
				foreach($sounds as $sound)
				{
					if(!EMPTY($sound['file_asset']) )
					{		   	
						$damfile = $sound['file_asset'];
					}
					elseif(!EMPTY($sound['media_asset']) )
					{		   	
						$damfile = $sound['media_asset'];
					}
					if(!EMPTY($damfile)) 
					{
						$filetype = 'MediaAsset'; 
						$filepath = "/files/".$damfile['path'];
						$filepath = "/files/".$damfile['path'];

						$beforeinsert = preg_replace('/\\.[^.\\s]{3,4}$/', '', $damfile['path']);
						$withinsertExt = $beforeinsert.'.d3fab463.png';
						$imgurl = $withinsertExt;
						$prevurl = $beforeinsert.'.2b0cb461.mp3';
	 
		
						$sndgallery .= "<br><hr><br>";
						//$sndgallery .= pr($sound);
						/**/
						$previewpath = $prevurl;
						$sndgallery .= "<audio class='maudioaudio' title='".$sound->name."' controls src='/files/".$previewpath."'>";
						$sndgallery .= "</audio>";
						$sndgallery .= $this->Html->link('↧', '/files/'.$previewpath, ['download'=>$sound->name, 'class'=>'btn btn-primary dropdown-item', 'download' ]);

						/**/
					}
				}
				$sndgallery .= "</p>";
				$sndgallery .= "</div>";
			}

?>
  <div id='popupwordplacer'> 
  	<div style="float:left;width:60%;">
			<?php
			if(!EMPTY($word->part_of_speech))
			{
				 echo '<div style="" class="badge rounded-pill bg-secondary float-end">';
				echo "<span style='' class=''>".$word->part_of_speech."</span>"; 
				echo "</div>";
			}
			?>
	  	<h1 style='font-weight:black;word-break:break-all;'><?= $word->name ?> :</h1>
	  	<h2 style='padding-left:15px;color:#424242;font-weight:lighter;'><?= $word->translated ?></h2>
	  	<hr>
	  	<?php
  			echo "<div id='detailviewaccordion'>";
	  		if(!EMPTY($word->sense->definition))
	  		{
	  			echo "<h3 class='shadow-sm border expand'>definition";
	  			echo ":</h3>";
	  			echo "<div class='shadow-sm border'><p>";
				echo $word->sense->definition;
	  			echo "</p></div>";
	  		}
	  		if(!EMPTY($word->sample_sentences) AND count($word->sample_sentences)>0)
	  		{
	  			echo "<h3 class='shadow-sm border expand'>sample sentences";
	  			echo ":</h3>";
	  			echo "<div class='shadow-sm border'><p>";
	  			echo "<ul>";
	  			foreach($word->sample_sentences as $sentence)
	  			{
					echo "<li id='previewpopsentence".$sentence->id."'";
					if(!EMPTY($sentence->sounds[0]) && !EMPTY($sentence->sounds[0]->media_asset->path))
					{  
						echo " class='playaudioitem' onclick='$.playSound(\"/files/".$sentence->sounds[0]->media_asset->path."\")'><button class='btn'><i class='fa fa-play'></i></button";
					}
					echo ">".$sentence->value."<div class='clear'></div></li>";
	  			}
	  			echo "</ul></p></div>";
	  		}
	  		if(!EMPTY($word->other_forms))
	  		{
	  			echo "<h3 class='shadow-sm border expand'>Other Form";
	  			if(count($word->other_forms)>1){echo "s";}
	  			echo ":</h3>";
	  			echo "<div class='shadow-sm border'><p>";
	  			echo "<ul>";
	  			foreach($word->other_forms as $form)
	  			{
	  				echo "<li>".$form->form_type." : ".$form->written_representation."</li>";
	  			}
	  			echo "</ul></p></div>";
	  		}
	  		echo "</div>";
	  	?>
	</div>
	<div style="float:right;width:40%;">
		<?php //
			echo $this->element('words/cover-media'); 
		?>
		<div id="wordpopeastaccordion">
		<?php
			if(!EMPTY($catsNtags))
			{
			?>
			<h3><?= __('keywords, search terms, categories') ?></h3>
			<div>
				<p>
					
					<div id='keywordsaccordion'>
						<?php
							if(!EMPTY($word->tags))
							{
								echo $taglist;
							}
						?>
						<?php
							if(!EMPTY($word->sense->classification_categories))
							{
								echo $keywordslist;
							}
						?>
					</div>
				</p>
			</div> 
			<?php
			}
			?>
			<?php
				if(!EMPTY($imggallery))
				{
					echo $imggallery;
				}
			?>
			<?php
				if(!EMPTY($sndgallery))
				{
					echo $sndgallery;
				}
			?>
		</div>
	</div> 
	<div style="clear:both;"></div> 
	<div class="col-12">
		<div id="wordcommentsaccordion" class='shadow-sm border'>
		<?php
		if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
		{?> 
			<h3 id='eastwordcomments' class='shadow-sm border expand'><?= __('Comments') ?></h3>
			<div>
			 <p> 
			   <?php echo $this->element('Comments/comments'); ?> 
			   <?php 
					$item = $word;
					echo $this->Comment->form($item); 
				?>    
			 </p>
			</div>
		<?php
		}
		?>
		</div>
	</div>
</div>
<script>
	function updateAllCKEForms()
	{
		for (instance in CKEDITOR.instances) {
				CKEDITOR.instances[instance].updateElement();
		}
	}
	function emptyAllCKEForms()
	{
		for (instance in CKEDITOR.instances) {
				CKEDITOR.instances[instance].setData('');
		}
	}
$(document).ready(function() { 

	maudio({
	  obj: '.maudioaudio' // or jQuery selector
	})
	
$('audio').on('loadeddata',function(){
  console.log('loadeddata')
})

$('audio').on('loadedmetadata',function(){
  console.log('loadedmetadata')
})

$('audio').on('loadstart',function(){
  console.log('loadstart')
})
    $( "#wordcommentsaccordion" ).accordion({
      collapsible: true,
      heightStyle: "content", 
      active: false
    });	 
    $( "#wordpopeastaccordion" ).accordion({
      collapsible: true,
      heightStyle: "content", 
      active: false
    });	     
	$( "#keywordsaccordion" ).accordion({
      collapsible: true,
      heightStyle: "content", 
      active: false
    });	 
    $( "#detailviewaccordion" ).accordion({
      collapsible: true,
      heightStyle: "content", 
      // active: false
    });	 
    $( ".replyaccord" ).accordion({
      collapsible: true,
      heightStyle: "content", 
      active: false
    });	 
	
		$("#tagforsynform").on( "submit", function( event ) {
			event.preventDefault();
			/* */
		 	 var tagformElement = document.querySelector("#tagforsynform");
			 var tagformData = new FormData(tagformElement);
	 
			$.ajax({
			type: 'post',
			url: $("#tagforsynform").attr('action')+'/<?php echo $word->id; ?>',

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
	
	
		var sampleTags = 	$("#readonlytags").val();
		 $("#readonlytags").tagit({
				readOnly: true,
				availableTags: sampleTags,
			  allowSpaces: true,
			  placeholderText: '',
			 afterTagAdded: function(event, ui) {
			 		$("#tagforsynform").submit(); 
			 }
		});
		
		var sampleCats = 	$("#readonlycategories").val();
		 $("#readonlycategories").tagit({
				readOnly: true,
				availableTags: sampleCats,
			  allowSpaces: true,
			  placeholderText: '',
			 afterTagAdded: function(event, ui) {
			 		$("#tagforsynform").submit(); 
			 }
		});
		
		$("a.reply").click( function(e){
				e.preventDefault();
				var rid=this.dataset.id; 
				$("div.replyform").find("[data-rid='"+rid+"']").attr('display', 'block');
 
			}); 
					 	
});
</script>
<style>
#detailviewaccordion ul li
{
    list-style: none;
}
#detailviewaccordion ul li:hover
{
    list-style-type: circle;
	background-color: #a7a7a7;
}
.playaudioitem>button
{
	margin-right: 13px;
}
</style>

<?php
	//echo $this->element('Feedback.sidebar');  
	echo $this->fetch('scriptBottom'); 
?>
