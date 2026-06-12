<?php
	if(EMPTY($lexicalEntry)&&!EMPTY($word))
	{
		$lexicalEntry = $word;
	}
?>
<div id='commentlistcontainerid' data-id='<?= $lexicalEntry->id; ?>'><?php
	// gallery of people images attached to this elder goes
	foreach($lexicalEntry->comments as $comment)
	{ ?>
		<div class='commentdiv'>
			<div class="comment-avatar">
				<i class="fa fa-user"></i> <?= $comment->user->username; ?>
					<?php
						/** /
						// check credentials for delete button.
						// owner of comment may delete
						// admins may delete
						/**/
						
			        	if($this->AuthLink->isAuthorized('/language-dictionary/LexicalEntries/delete'))
			        	{
			        		echo $this->Form->postButton(__('🗑️Delete'), 
			        		[
			        			'controller' => 'Comments', 
			        			'action' => 'delete', 
			        			'plugin' => 'Kareylo/Comments', 
			        			$comment->id
			        		], 
			        		[
								'data-id' => $comment->id,
								'class' => 'deleteComment', 
			        			'confirm' => __('Are you sure you want to delete # {0}?', $comment->id), 
				        		'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;'
			        		]);
				        }
					?>
			</div>
			<div class="comment-container">
				<div class="comment-author">
					<span class="comment-date">on <span
						    class="underline"><?= $comment->created->format("l, d M y"); ?></span> at <span
						    class="underline"><?= $comment->created->format("H:i:s"); ?></span></span>
				</div>
				<div class="comment-content">
					<?= html_entity_decode($comment->content); ?>
				</div>
			<div class='replyaccord'>
				<?php if ($connected): ?>
				<h3><i class="fa fa-reply"></i> Reply</h3>
				<div><p>
				<?= $this->Form->create('Comments', ['class' => 'replyForm', 'url' => ['controller' => 'Comments', 'action' => 'add', 'plugin' => 'Kareylo/Comments']]); ?>
					<?= $this->Flash->render('comment'); ?>
					<?php // echo $this->Form->control('content', ['id'=>'replycontent'.$comment->id, 'label' => __('reply'), 'type' => 'textarea', 'placeholder' => 'leave a reply']); ?>
					<?php 
					echo $this->Ckeditor->textarea('content', ['type'=>'textarea', 'id'=>'replycontent'.$comment->id, 'label'=>false, 'style'=>'height:400px', 'class'=>'form-control'], ['language'=>'en', 'uiColor'=>'#14B8a1'], 'basic');
					//echo $this->CKEditor->replace('replycontent'.$comment->id); ?>
					<?= $this->Form->hidden('ref', ['value'=>'LanguageDictionary.LexicalEntries']); ?>
					<?= $this->Form->hidden('ref_id', ['value'=>$lexicalEntry->id]); ?>
					<?= $this->Form->unlockField('parent_id'); ?>
					<?= $this->Form->hidden('parent_id', ['default' => null, 'id' => 'thisparentid'.$comment->id, 'value'=>$comment->id]); ?>
					<?= $this->Form->button(__('reply'), ['class'=>['btn','btn-primary','ui-corner-all']]) ?>
				<?= $this->Form->end() ?>
				</p></div>

				  <?php endif; ?>
						<?php
							if(count($comment->children)>0)
							{ ?> 
							 <?php  
								echo "<h3><i class='fa fa-caret-square-o-down' aria-hidden='true'></i> View".count($comment->children)." replies</h3>";
								echo "<div>
								<p>";
								foreach($comment->children as $reply)
								{
								//echo pr($reply);
								echo "<div class='replycontainer' style='margin-left: 50px;'>";
								?>
									<div class="comment-avatar">
										<i class="fa fa-user"></i> <?= $reply->user->username; ?>
										<?php
											/** /
											// check credentials for delete button.
											// owner of comment may delete
											// admins may delete
											/**/
											
											if($this->AuthLink->isAuthorized('/language-dictionary/LexicalEntries/delete'))
											{
												echo $this->Form->postButton(__('🗑️Delete'), 
												[
													'controller' => 'Comments', 
													'action' => 'delete', 
													'plugin' => 'Kareylo/Comments', 
													$reply->id
												], 
												[
													'data-id' => $reply->id,
													'class' => 'deleteComment', 
													'confirm' => __('Are you sure you want to delete # {0}?', $reply->id),
													'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;'
												]);
											}
										?>
									</div>
									<div class="comment-container">
										<div class="comment-author">
											<span class="comment-date">on <span
													class="underline"><?= $reply->created->format("l, d M y"); ?></span> at <span
													class="underline"><?= $reply->created->format("H:i:s"); ?></span></span>
										</div>
										<div class="comment-content">
											<?= html_entity_decode($reply->content); ?>
										</div>
										
									</div>
								 </div> 
								  <?php
								}
								echo "</p>
							 </div>"; 
							}
						?>
					  </div> 
				  </div> 
			</div>
		<?php
		}
		?>
			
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
		$( ".replyaccord" ).accordion({
		  collapsible: true,
		  heightStyle: "content", 
		  active: false
		});	  

		$("a.reply").click( function(e){
			e.preventDefault();
			var rid=this.dataset.id; 
			$("div.replyform").find("[data-rid='"+rid+"']").attr('display', 'block');

			/** /	var t=this.dataset.id;
			document.querySelector("input[name=parent_id]").value=t;
			var u=this.dataset.username; 
			$('label[for=content]').html('<i class="fa fa-reply"></i>replying to '+u+'<br> <button id="cancelreplybuttonid">x</button> cancel reply');
			$('textarea#content').attr('placeholder','replying to '+u);
			/** /	
			$("#cancelreplybuttonid").click( function(e){
				e.preventDefault(); 
				document.querySelector("input[name=parent_id]").value=null; 
				$('label[for=content]').html('Comment');
				$('textarea#content').attr('placeholder','leave a comment');
			});
			/**/
		});
				
		$(".replyForm").submit(function(event){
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
				   complete: function(data){
					   //confirm(data);     
					   $.ajax({
						   url:'/language-dictionary/lexicalEntries/get-comment-list/<?php echo $lexicalEntry->id; ?>/',
						   type:'POST',
						   data:{'lexicalEntryid':<?php echo $lexicalEntry->id; ?>},
						   success: function(result){
							   $("#commentlistcontainerid").html(result);  
								$("#loading").hide(20); 
						   }
						}); 
					   emptyAllCKEForms();
						$("#loading").hide(20); 
				   }
				}); 
		}); 
		
		$(".deleteComment").click(function(event){
			event.preventDefault();
			var cform = $(this).closest("form"); 
			var cdata = $(this).closest("form").serialize(); 
		   $.ajax({
			   url:cform.attr("action"),
			   type:'POST',
			   //data:cdata,
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
					//$('#pagination-container').hide(23);
					$("#loading").show(20); 
				},
			   complete: function(data){
				   //confirm(data);     
				   $.ajax({
					   url:'/language-dictionary/LexicalEntries/get-comment-list/<?php echo $lexicalEntry->id; ?>/',
					   type:'POST',
					   data:{'lexicalEntryid':<?php echo $lexicalEntry->id; ?>},
					   success: function(result){
						   $("#commentlistcontainerid").html(result);  
					$("#loading").hide(20); 
					   }
					}); 
					$("#loading").hide(20); 
			   }
			});  
		}); 
	}); 
	</script>
</div>
 
<?php 
	echo $this->fetch('scriptBottom'); 
?>