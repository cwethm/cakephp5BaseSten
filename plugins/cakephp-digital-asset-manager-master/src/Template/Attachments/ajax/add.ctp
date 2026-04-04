<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $attachment
 */
 if(!EMPTY($attachment->image_asset))
 {
 	$damfile = $attachment->image_asset;
 	$filetype = "ImageAsset";
 	$thumbname	= 'small';
 }
?> 
<div class="attachments form">
	<?php echo $this->Image->display($damfile, $thumbname); ?>
</div>
