<div class="frame">
    <a href="#">
        <!--image here-->
        <?php
        	//echo $this->Image->display($asset['document_assets'], 'preview');
        	$previewurl = $this->Dam->damUrl($prevasset['document_asset'], 'preview');
        	echo '<iframe src = "/ViewerJS/#/files'.DS.$previewurl.'" width="330" height="400" allowfullscreen webkitallowfullscreen></iframe>';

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
