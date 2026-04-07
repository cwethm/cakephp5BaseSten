<?php
?>
		<tr class='entry-list-row d-flex' data-row-id='<?= $lexicalEntry->id ?>'>
			<td class="thumbsndtd col">
			
			<div id='preview<?php echo $lexicalEntry->id; ?>' class='thumbsnd'>
			  <span class='row-multi-selector'>
			    <input type="checkbox" name="data[LexicalEntries][id][]" data-row-id="<?= $lexicalEntry->id ?>" id="multicheckbox-<?= $lexicalEntry->id ?>" class="regular-checkbox row-select-checkbox" /><label for="multicheckbox-<?= $lexicalEntry->id ?>"></label>
			  </span>
				<?php
				if(!EMPTY($lexicalEntry->sense->coverimg))
				{ ?> 
				<script>
					$( document ).ready(function() {
						getCoverImg(<?= $lexicalEntry->sense->coverimg; ?>, <?= $lexicalEntry->id; ?>);
					});
				</script>
				<?php
				}
				elseif(!EMPTY($lexicalEntry->coverimg))
				{ ?> 
				<script>
					$( document ).ready(function() {
						getCoverImg(<?= $lexicalEntry->coverimg; ?>, <?= $lexicalEntry->id; ?>);
					});
				</script>
				<?php
				}
				if(!EMPTY($lexicalEntry->coversound))
				{ ?> 
				<script>
					$( document ).ready(function() {
					getCoverSound(<?= $lexicalEntry->coversound; ?>, <?= $lexicalEntry->id; ?>);
					});
				</script>
				<?php
				}
				elseif(!EMPTY($lexicalEntry->sense->coversnd))
				{ ?> 
				<script>
					$( document ).ready(function() {
					getCoverSound(<?= $lexicalEntry->sense->coversnd; ?>, <?= $lexicalEntry->id; ?>);
					});
				</script>
				<?php
				}
				?>
			</div>
			
			</td> 
			<td class="wordpopituptd col-4 col-lg-4"  data-bs-toggle='modal' data-bs-target='#ModalBox' data-entry-id="<?= $lexicalEntry->id ?>"><?= h($lexicalEntry->name) ?></td>
			<td class="wordpopituptd col"  data-bs-toggle='modal' data-bs-target='#ModalBox' data-entry-id="<?= $lexicalEntry->id ?>"><?= h($lexicalEntry->translated) ?></td>
                <?php
				 /**/
				if($this->UserAuth->isAdmin()) 
				{ ?>
                    <td class="wordpopituptd d-none d-xl-table-cell col-xl-1" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($lexicalEntry->result_order) ?></td>
                    <?php 
				}
				?>
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
				{?> 
			<td class="wordpopituptd d-none d-lg-table-cell col-lg-1"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $lexicalEntry->id; ?>"><?= h($lexicalEntry->created) ?></td>
			<td class="wordpopituptd d-none d-lg-table-cell col-lg-1"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $lexicalEntry->id; ?>"><?= h($lexicalEntry->modified) ?></td>
			<td class="actions col-1">
			  <div class="btn-group">
				<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
				   <?= __('⚙') ?>
				</button>
					<div class="dropdown-menu">
					<?php // echo $this->Html->link(__('View'), ['controller' => 'LexicalEntries', 'action' => 'view', $lexicalEntry->id]); ?>
					<?php
						echo "<div class='trashActions";
						if(!EMPTY($lexicalEntry->trashed))
						{
							echo " showTrashActions";
						}
						echo "'>";
						
						if($this->UserAuth->HP( 'LexicalEntries', 'restore', 'LanguageDictionary')) 
						{ 
							echo $this->Html->link(__('Restore'), ['controller' => 'LexicalEntries', 'action' => 'restore', $lexicalEntry->id], ['class'=>'btn btn-restore dropdown-item', 'target'=>'_blank', 'data-target'=>'restore', 'data-item-id'=>$lexicalEntry->id]);
						}
							echo "</div>";
						echo "<div class='entryActions";
						if(EMPTY($lexicalEntry->trashed))
						{ 
							echo " showEntryActions";
						}
						echo "'>"; 
							?>

							<?php
							if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postLink(__('✎'), ['controller' => 'LexicalEntries', 'action' => 'edit', $lexicalEntry->id], [ 'data'=>[],'class'=>'actionlink dropdown-item', 'escape'=>false]) ?>
							<?php
							} ?>
							<?php
								if($this->UserAuth->HP( 'LexicalEntries', 'ajax-delete', 'LanguageDictionary')) 
								{?> 
									<?= $this->Html->link(__('🗑'), ['controller' => 'LexicalEntries', 'action' => 'ajax-delete', $lexicalEntry->id], [ 'class'=>'btn btn-delete dropdown-item deleteActionLink', 'target'=>'_blank', 'data-target'=>'delete', 'data-item-id'=>$lexicalEntry->id, 'data-table-name'=>'language-dictionary/lexical-entries', 'data-deleted-view'=>$deleted_view]) ?> 
								<?php
								}?>
							<?php
						echo "</div>";
					?>
					</div>
				</div>
			</td>
				<?php
				}
			?>
		</tr> 
<script>
	$('.trashActions').hide();
	$('.entryActions').hide();
	$('.showTrashActions').show();
	$('.showEntryActions').show();
	
	
	$(document).ready(function() {
		/**/
		$(".btn-delete[data-item-id=<?php echo $lexicalEntry->id; ?>]").click(function(event) {
			event.preventDefault(); 
			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
			{
				deleteEntry(this);
			}
			else
			{
				return false;
			}
		});
	});
</script>
