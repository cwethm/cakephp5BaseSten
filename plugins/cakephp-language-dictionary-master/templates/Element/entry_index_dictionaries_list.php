<div id="updateDictionariesIndex"><?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
?> 
<?php 
	$this->Paginator->options(['model' => 'Dictionaries']);
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
?>
	
	<table class="table table-bordered table-condensed table-hover table-sm" id="dictionaries-side-list" style="width:100%;">
		<thead>
		<tr>
			<th class="psorting"><?php echo  __('id'); ?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('Dictionaries.name', __('Name'));?></th>
			<th class="psorting"><?php echo "Languages" ;?></th>
			<?php
				if($this->UserAuth->HP( 'Dictionaries', 'edit', 'LanguageDictionary')) 
				{?>  
			<th class=""><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($dictionarylist as $entry): ?>
		<tr>
			<td><?= $entry->id ?></td>
			<td><?= $entry->name ?></td>
			<td><?php
				if(!EMPTY($entry->languages[0]))
				{
					echo $entry->languages[0]['name'];
				}
				if(!EMPTY($entry->languages[1]))
				{
					echo ", ".$entry->languages[1]['name'];
				}
			?></td>
			<?php
				if($this->UserAuth->HP( 'Dictionaries', 'edit', 'LanguageDictionary')) 
				{?>  
					<td class="actions">
					  <div class="btn-group">
						<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
						   <?= __('⚙') ?>
						</button>
							<div class="dropdown-menu">
							<?= $this->Html->link(__('Edit'), ['controller' => 'Dictionaries', 'action' => 'edit', $entry->id], [ 'class'=>'btn actionlink dropdown-item', 'escape'=>false]) ?>
							<?= $this->Html->link(__('filter entry list'), "#", [ 'class'=>'btn btn-filter actionlink dropdown-item', 'data-filter-key'=>'dictionaries_in[_ids][]', 'data-filter-id'=>$entry->id, 'escape'=>false]) ?>
							</div>
						</div>
					</td>
				<?php
				}
			?>
		</tr> 
		<?php endforeach; ?>
		</tbody>
	</table>

<?php 
if(!empty($dictionarylist)) 
{
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of dictionaries')]);
}
?>
<script>
$(document).ready(function() {
	$('.btn-filter').one('click', function(event){
		event.preventDefault();
		var thisfilterkey = $(this);
		var filterField = $('#qsearchform').find('.form-control:input[name="'+thisfilterkey.data('filter-key')+'"]');
		var filterKey = $(thisfilterkey).data('filter-id');
		if(filterField.closest('div').hasClass('select'))
		{
			filterField.find("option[value='"+filterKey+"']").prop('selected', true);
		}
		$('#qsearchform').submit();
	});
});
</script>