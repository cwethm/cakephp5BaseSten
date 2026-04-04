<?php
	if(EMPTY($lexicalEntry)&&!EMPTY($word))
	{
		$lexicalEntry = $word;
	}
?>
<div class='commentform'>
<?= $this->Form->create($comment, ['class' => 'commentFormForm', 'id' => 'commentForm'.$lexicalEntry->id, 'url' => ['controller' => 'Comments', 'action' => 'add', 'plugin' => 'Kareylo/Comments']]); ?>
    <?= $this->Flash->render('comment'); ?>
	<?php echo $this->Ckeditor->textarea('content', ['type'=>'textarea', 'id'=>'commentcontent'.$lexicalEntry->id, 'label'=>false, 'style'=>'height:400px', 'class'=>''], ['language'=>'en'], 'standard'); ?>	
    <?php // echo $this->Form->control('content', ['id'=>'commentcontent'.$lexicalEntry->id, 'label' => __('Comment'), 'type' => 'textarea', 'placeholder' => 'leave a comment']); ?>
<?php // echo $this->CKEditor->replace('commentcontent'.$lexicalEntry->id); ?>
    <?= $this->Form->hidden('ref'); ?>
    <?= $this->Form->hidden('ref_id'); ?>
    <?= $this->Form->unlockField('parent_id'); ?>
    <?= $this->Form->hidden('parent_id', ['default' => null, 'id' => 'replyparentid'.$lexicalEntry->id]); ?>
    <?= $this->Form->button(__('Save Comment'), ['class'=>['btn','btn-primary','ui-corner-all']]) ?>
<?= $this->Form->end() ?>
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
	$( document ).ready(function() {
		$('#commentForm<?= $lexicalEntry->id ?>').on('submit', function(event){
			event.preventDefault();
			updateAllCKEForms();
		  		var fdata = $(this).serialize();
			   $.ajax({
				   url:$(this).attr("action"),
				   type:'POST',
				   data:fdata,
					beforeSend: function(xhr) {
						xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
						//$('#pagination-container').hide(23);
						$("#loading").show(20); 
					},
					complete: function(string){
						//$("#pagination-container").show(200); 
					   emptyAllCKEForms();
						$("#loading").hide(20); 
					} 
				}).done(function(data){
					 $.ajax({
						   url:'/language-dictionary/lexical-entries/get-comment-list/<?php echo $lexicalEntry->id; ?>/',
						   type:'POST',
						   data:{'lexicalEntryid':<?php echo $lexicalEntry->id; ?>},
						   success: function(result){
							   $("#commentlistcontainerid").html(result);
						   },
						   complete: function(string){
								emptyAllCKEForms();
								$("#loading").hide(20); 
						   }
						});
						$("#loading").hide(20); 
				}); 
		});
		
	});
</script>
</div>
<?php 
	echo $this->fetch('scriptBottom'); 
?>