<div class="frame">
 
        <!--image here-->
		<?php
			if( !EMPTY($word->sense->cover_img->image_asset) )
			{
				echo $this->Image->display($word->sense->cover_img->image_asset, 'medium');
			}
			else
			{
				echo $this->Html->image('default.png', ['alt' => 'default']);
			}
		?> 
		<?php
	    	if(!EMPTY($word->sense->cover_sound->media_asset))
	    	{
	    	
				$beforeinsert = preg_replace('/\\.[^.\\s]{3,4}$/', '', $word->sense->cover_sound->media_asset['path']); 
				$prevurl = $beforeinsert.'.2b0cb461.mp3';
	    		$onclickcode = '$.playSound("/files/'.$prevurl.'")';
			    echo "<button class='btn' onclick='".$onclickcode."'><i class='fa fa-play'></i></button>";
	    		unset($sndfile);
	    	}
	    	else
	    	{
	    		$onclickcode = "";
	    	}
    	?>
</div>

<style>

/* everything below is not required */
.frame button
{
	position: absolute;
	top: 5px;
	right: 5px;
	z-index: 99;
}

/* everything below is not required */
.frame span {
  font-family: arial, sans-serif;
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  text-align: right;
  color: white;
  background: rgba(0,0,0,0.4);
  font-size: 12px;
}
</style>
