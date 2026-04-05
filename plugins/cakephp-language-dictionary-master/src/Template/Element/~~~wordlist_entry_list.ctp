<?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
?> 
<?php 
	//$this->Paginator->options(['model' => 'LexicalEntriesWordLists']);
	echo $this->Element('pagination_table_general_lexial_entires_word_list', ['finderoptions'=>$finderoptions,'filterParams'=>$filterParams]);
?>
<?php if(!empty($lexicalEntries	)) { ?>
<?php if(!empty($lexicalEntries	)) {
/**/   
}?>
			
	<table class="table table-bordered table-condensed table-hover table-sm" id="lexical-entry-word-lists-list-table" style="width:100%;">
		<thead>
		<tr>
			<th class="psorting thumbsnd"><?php echo  __('thumb'); ?>
			  <span class='list-row-multi-selector'>
			    <input type="checkbox" name="select-all"  id="select-all" class="regular-checkbox list-row-select-check-all" /><label for="select-all"></label>
			  </span><div class="listidsLog d-none"></div></th>
			<th class="psorting"><?php echo $this->Paginator->sort('LexicalEntries.name', __('Canonical Form'));?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('LexicalEntries.translated', __('Translated Form'));?></th>
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit')) 
				{?>  
			<th class=""><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
		</thead>
		<tbody>
		<?php 
		foreach ($lexicalEntries as $entry)
		{
			if(EMPTY($entry->lexical_entry))
			{
				$entry->lexical_entry = $entry;
			}
			if(!EMPTY($entry->lexical_entry->trashed))
			{
				echo "<tr class='entry-list-row alert alert-danger' data-row-id='".$entry->id."'>";
			}
			else
			{
				echo "<tr class='entry-list-row' data-row-id='".$entry->id."'>";
			}
		?> 
			<td>
			
			<div id='listpreview<?php echo $entry->lexical_entry->id; ?>' class='thumbsnd'>
			  <span class='list-row-multi-selector'>
			    <input type="checkbox" name="data[LexicalEntriesWordLists][id][]" data-row-id="<?= $entry->id ?>" id="listmulticheckbox-<?= $entry->id ?>" class="regular-checkbox list-row-select-checkbox" /><label for="listmulticheckbox-<?= $entry->id ?>"></label>
			  </span>
			</div>
			
			</td> 
			<td class="wordpopituptd" data-entry-id="<?php echo $entry->lexical_entry->id; ?>"><?= h($entry->lexical_entry->name) ?></td>
			<td class="wordpopituptd" data-entry-id="<?php echo $entry->lexical_entry->id; ?>"><?= h($entry->lexical_entry->translated) ?></td>
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit')) 
				{?>  
			<td class="actions">
			  <div class="btn-group">
				<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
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
		</tbody>
	</table>

<?php if(!empty($wordList->lexical_entries	)) {
// echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
?>
<?php
}?>
<?php } ?>
<script>
	$(document).ready(function() {
		/**/
		$(".btn[data-target='delete']").click(function(event) {
			event.preventDefault(); 
			if(confirm('Are you sure you want to remove #'+$(this).data('item-id')+'?'))
			{
				deleteItem(this);
			}
			else``
			{
				return false;
			}
		});
	$("#lexical-entry-word-lists-list-table").on('change', '.list-row-select-check-all', function (event) {
	    $("input.list-row-select-checkbox").prop('checked', $(this).prop('checked') ); //('checked', $(this).prop('checked'));
		var idsList = "";
		var idsArr = [];
		var rowsSelected = 0;
		$('input.list-row-select-checkbox:checked').each(function(index){
			idsList += $(this).data('row-id')+",";
			rowsSelected = 1;
		})
		$('.listidsLog').html('');
		if(rowsSelected==1)
		{
			$('.list-multi-action').show(23);
		}
		else
		{
			$('.list-multi-action').hide(31);
		}
		$('.listidsLog').html(idsList);
		$('.idsinputfield').val(idsList);
		console.log(idsList);
	});
	$("#lexical-entry-word-lists-list-table").on('click', '.list-row-select-checkbox', function(event){
		var idsList = "";
		var idsArr = [];
		var rowsSelected = 0;
		$('input.list-row-select-checkbox:checked').each(function(index){
			idsList += $(this).data('row-id')+",";
			rowsSelected = 1;
		})
		$('.listidsLog').html('');
		if(rowsSelected==1)
		{
			$('.list-multi-action').show(23);
		}
		else
		{
			$('.list-multi-action').hide(31);
		}
		$('.listidsLog').html(idsList);
		$('.idsinputfield').val(idsList);
		console.log(idsList);
	});
	});
</script>
	<?= $this->fetch('scriptBottom') ?>