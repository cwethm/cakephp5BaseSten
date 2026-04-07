<?php
echo $this->Html->image( '/img/'.$this->Image->imageUrl($asset->image_asset, 'small', ['extension'=>$asset->image_asset->extension]), ['class'=>'listthumb']);
?>

