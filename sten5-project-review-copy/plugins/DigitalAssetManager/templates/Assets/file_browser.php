<?php echo $this->Html->script('//code.jquery.com/jquery-3.7.1.min.js', ['block' => true, 'once' => true]); ?>
<?= $this->AssetGalleryView->render($assets->toArray(), $model, $foreignKey) ?>
