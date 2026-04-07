<?php
$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $prevasset['media_asset']['path']);
$AwithoutExt = $withoutExt.'.2b0cb461.mp3';
 
$IwithoutExt = DS."img".DS.$withoutExt.'.d3fab463.png';
if(!file_exists(WWW_ROOT.$IwithoutExt))
{
	$IwithoutExt = "/img/default.png";
}
?>

<div class="frame">
    <a href="#">
  		<?php echo $this->Html->image($IwithoutExt, [ 'alt' => $prevasset['name']]); ?>
      <!--image here-->
        <?php
		     // audio element
		    echo '<audio id="player" controls>';
				echo '<source src="/files/'.$AwithoutExt.'" type="'.$prevasset['media_asset']['mime_type'].'">';
				//<source src="/path/to/audio.ogg" type="audio/ogg">
			echo '</audio>';
	   ?> 
    </a>
</div>

<style>
.frame {
  height: 350px; /*can be anything*/
  width: 350px; /*can be anything*/
  display: inline-block;
  vertical-align: top; /*not required*/
  background: #676767;
  border: 5px solid #c4c4c4; /*not required*/
  position: relative;
}

img {
  max-height: 100%;
  max-width: 100%;
  width: auto;
  height: auto;
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  margin: auto;
}

/* everything below is not required */
.frame span {
  font-family: arial, sans-serif;
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  text-align: center;
  color: white;
  background: rgba(0,0,0,0.4);
  font-size: 12px;
}
</style>
