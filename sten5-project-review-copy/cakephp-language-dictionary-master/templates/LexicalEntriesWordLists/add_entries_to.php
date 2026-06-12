<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lexicalEntriesWordList
 */
?>
<?php 
		foreach ($lexicalEntries as $entry)
		{ ?>
            <tr class="entry-list-row col-12"data-row-id="<?php echo $entry->id; ?>" data-item-id="<?php echo $entry->id; ?>">
                <td style="text-align: center; width:15px" class='col-1' >
                    <input class="checkbox select-row list-row-select-checkbox" data-input-id="ids" data-rows-group-id="lexical-entry-word-list-ids" type="checkbox">
                </td>
                <td class="thumbsndtd col-1 wordpopituptd" data-bs-toggle='modal' data-bs-target='#ModalBox'>
                    <div class="thumbsnd entrypreview" data-word-id="<?php echo $entry->lexical_entry->id; ?>" data-img-id="<?php
                            if(!EMPTY($entry->lexical_entry->sense->cover_img->id))
                            {
                                echo $entry->lexical_entry->sense->cover_img->id;
                            }?>">
                        <script>    
                            $(document).ready(function() {
                                <?php
                                    if(!EMPTY($entry->lexical_entry->sense->cover_sound->id))
                                    {
                                    ?>
                                        getCoverSound(<?php echo $entry->lexical_entry->sense->cover_sound->id; ?>, <?php echo $entry->lexical_entry->id; ?>, 'entrypreview');
                                    <?php
                                    }
                                ?>
                            });
                        </script>
                    </div>
                </td>

                <td class="wordpopituptd col-4 col-lg-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($entry->lexical_entry->name) ?></td>
                <td class="wordpopituptd col-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($entry->lexical_entry->translated) ?></td>
			
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit')) 
				{?>  
			<td class="actions col-1">
			  <div class="btn-group">
				<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
				   <?= __('⚙') ?>
				</button>
					<div class="dropdown-menu">
							<?= $this->Html->link(__('Remove form list'), ['controller' => 'LexicalEntriesWordLists', 'action' => 'ajax-delete', $entry->id], [ 'class'=>'btn btn-delete dropdown-item deleteActionLink', 'target'=>'_blank', 'data-target'=>'delete', 'data-item-id'=>$entry->id, 'data-table-name'=>'language-dictionary/lexical-entries-word-lists', 'data-deleted-view'=>0]) ?> 
							<?php
							if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postLink(__('✎'), ['controller' => 'LexicalEntries', 'action' => 'edit', $entry->lexical_entry->id], [ 'data'=>['closetab'=>'close'],'class'=>'actionlink dropdown-item', 'escape'=>false, 'target'=>'_blank']) ?>
							<?php
							} ?>
					</div>
				</div>
			</td>
				<?php
				}
			?>
		</tr> 
<?php } ?>