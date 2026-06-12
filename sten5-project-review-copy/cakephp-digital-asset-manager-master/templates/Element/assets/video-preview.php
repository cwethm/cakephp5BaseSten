<?php
$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $prevasset['media_asset']['path']);
$VwithoutExt = $withoutExt.'.cb7ab36c.webm';
 
$IwithoutExt = DS."img".DS.$withoutExt.'.d3fab463.jpg';
if(!file_exists(WWW_ROOT.$IwithoutExt))
{
	$IwithoutExt = "/img/default.png";
}
?>

<div class="frame">
    <a href="#">
      <!--image here-->
       <video poster="<?php echo $IwithoutExt; ?>" id="player" playsinline controls>
<?php
	echo '<source src="'.DS.'files'.DS.$VwithoutExt.'" type="video/webm">';

?>
			<!-- Captions are optional -->
		</video> 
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

video {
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
