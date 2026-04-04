<?php 
	$this->Paginator->options(['model' => 'WordLists']);
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Lists')]);
?>
<div class="wordLists index col-12 mp-0" id="wordlists-side-list"> 
    <table class="table table-bordered table-condensed table-hover table-sm" id="wordlists-side-list-table">
        <thead>
            <tr>
                <th scope="col" class="d-none"><?= $this->Paginator->sort('id') ?></th>  
                <!-- <th scope="col"><?= $this->Paginator->sort('list_type', 'type') ?></th> -->
                <th scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th scope="col"  class="d-none d-xxl-block"><?= $this->Paginator->sort('description') ?></th>   
                <th scope="col"><?= _('#') ?></th>
                <th scope="col" class="actions"><?php echo '<i class="bi bi-gear"></i>'; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($wordLists as $wordList): ?>
            <tr>
                <td class="d-none"><?= $this->Number->format($wordList->id) ?></td>  
                <!-- <td><?php echo $this->Html->icon('edit'); ?></td> -->
                <td><?= h($wordList->name) ?></td>
                <td class="d-none d-xxl-block"><?= h($wordList->description) ?></td>  
                <td><?= h($wordList->total_lexical_entries) ?></td>
                <td class="actions">
				  <div class="btn-group">
					<button type="button" class="btn btn-primary dropdown-toggle m-0 p-0" data-bs-toggle="dropdown"><?php echo '<i class="bi bi-gear"></i>'; ?></button>
						<div class="dropdown-menu">
							<div>
							<?= $this->Html->link(__('View'), ['controller' => 'WordLists', 'action' => 'view', $wordList->id],['class'=>'btn btn-view dropdown-item', 
							'data-title'=>'Word List View', 'target' => '_blank']) ?>
							<?php /** / 
								echo $this->Html->link(__('Open'), ['controller' => 'LexicalEntries', 'action' => 'index',],
									['class'=>'btn btn-view dropdown-item word_list_open', 'data-word-list-id'=>$wordList->id ]
								) 
							/**/ ?>
							<?php echo $this->Html->link(__('add words to list'), ['controller' => 'LexicalEntriesWordLists', 'action' => 'addEntriesTo', $wordList->id], ['class'=>'btn modalformpopper dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#lexicalentrieswordlistsformmodal', 'data-title'=>'add entries tolist', 'data-add-table'=>'#notablepersists', 'data-save-div'=>'.addentriestosavediv', 'data-row-id'=>$wordList->id]); ?>
							<?php echo $this->Html->link(__('Export CSV'), ['controller' => 'WordLists', 'action' => 'export', $wordList->id],['class'=>'btn btn-view dropdown-item']); ?>
							<?php echo $this->Html->link(__('Export FV'), ['controller' => 'WordLists', 'action' => 'exportFV', $wordList->id],['class'=>'btn btn-view dropdown-item']); ?>
							<?php echo $this->Html->link(__('Export FV Media'), ['controller' => 'WordLists', 'action' => 'exportFVZip', $wordList->id],['class'=>'btn btn-view dropdown-item']); ?>
							<?php
								//echo $this->Form->postLink(__('Delete'), ['controller' => 'WordLists', 'action' => 'delete', $wordList->id], ['confirm' => __('Are you sure you want to delete # {0}?', $wordList->id)]);
							?>
							</div>
						</div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div>
</div>
<div class="modal fade modaladdrow" id="wordlistslistmodal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Word Lists</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  </div>
      <div class="modal-footer modaladdrow-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
	</div>
  </div>
</div> 
<script>
	$(document).ready(function(){
		$('.word_list_open').on('click', function(event){
			event.preventDefault();
			$("#qsearchform").find("input[name='word_lists_in[_ids][]']").val($(this).data('word-list-id'));
			$("#search-wordLists-in").find("option").prop('selected', false);
			$("#search-wordLists-in").find("option[value='"+$(this).data('word-list-id')+"']").prop('selected', true);
			$('#qsearchform').trigger('submit');
		});
		$('#wordlistslistmodal').on('show.bs.modal', function(event){
			var button = $(event.relatedTarget) // Button that triggered the modal
			var thishref = button.attr('href') // Extract info from data-* attributes
			// If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
			// Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
			var modal = $(this)
			if(thishref)
			{
				modal.find('.modal-body').load(thishref);
			}
		});
	});
</script>
</div> 
