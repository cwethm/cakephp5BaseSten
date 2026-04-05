<div class='replyform' style='display:none;' data-rid='<?php echo $comment->id; ?>'>
<?= $this->Form->create($comment, ['class' => 'replyForm', 'url' => ['controller' => 'Comments', 'action' => 'add', 'plugin' => 'Kareylo/Comments']]); ?>
    <?= $this->Flash->render('comment'); ?>
	<?php echo $this->Ckeditor->textarea('content', ['type'=>'textarea', 'id'=>'replycontent'.$comment->id, 'label'=>false, 'style'=>'height:400px', 'class'=>''], ['language'=>'en'], 'standard'); ?>	
    <?php // echo $this->Form->control('content', ['id'=>'commentcontent'.$lexicalEntry->id, 'label' => __('Comment'), 'type' => 'textarea', 'placeholder' => 'leave a comment']); ?>
<?php // echo $this->CKEditor->replace('commentcontent'.$lexicalEntry->id); ?>
    <?= //$this->Form->control('content', ['id'=>'replycontent'.$word->id, 'label' => __('reply'), 'type' => 'textarea', 'placeholder' => 'leave a reply']); ?>
<?php //echo $this->CKEditor->replace('replycontent'.$word->id;); ?>
    <?= $this->Form->hidden('ref'); ?>
    <?= $this->Form->hidden('ref_id'); ?>
    <?= $this->Form->unlockField('parent_id'); ?>
    <?= $this->Form->hidden('parent_id', ['default' => null, 'id' => 'replyparentid<?php echo $word->id; ?>', 'value'=>$comment->id]); ?>
    <?= $this->Form->button(__('reply'), ['class'=>['btn','btn-primary','ui-corner-all']]) ?>
<?= $this->Form->end() ?>
</div>
