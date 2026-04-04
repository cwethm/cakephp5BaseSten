<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $wordList
 */
?>
<tr>
	<td><?= $this->Number->format($wordList->id) ?></td>  
	<td><?php echo $this->Html->icon('edit'); ?></td>
	<td><?= h($wordList->name) ?></td>
	<td><?= h($wordList->description) ?></td>  
	<td class="actions">
	  <div class="btn-group">
		<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
		   <?= __('⚙') ?>
		</button>
			<div class="dropdown-menu">
				<div>
				<?= $this->Html->link(__('View'), ['controller' => 'WordLists', 'action' => 'view', $wordList->id],['class'=>'btn btn-view dropdown-item', 'data-toggle'=>'modal','data-target'=>'#wordlistslistmodal', 
				'data-title'=>'Word List View']) ?>
				<?php echo $this->Html->link(__('add words to list'), ['controller' => 'LexicalEntriesWordLists', 'action' => 'addEntriesTo', $wordList->id], ['class'=>'btn modalformpopper dropdown-item', 'data-toggle'=>'modal', 'data-target'=>'#lexicalentrieswordlistsformmodal', 'data-title'=>'add entries tolist', 'data-add-table'=>'#notablepersists', 'data-save-div'=>'.addentriestosavediv', 'data-row-id'=>$wordList->id]); ?>
				<?php //echo $this->Html->link(__('Edit'), ['controller' => 'WordLists', 'action' => 'edit', $wordList->id]); ?>
				<?php
					//echo $this->Form->postLink(__('Delete'), ['controller' => 'WordLists', 'action' => 'delete', $wordList->id], ['confirm' => __('Are you sure you want to delete # {0}?', $wordList->id)]);
				?>
				</div>
			</div>
	</td>
</tr>
<script>
	$(document).ready(function() {
		$("#lexicalentries-wordlists-wordlistsids").append(new Option("<?php echo $wordList->name; ?>", "<?php echo $wordList->id; ?>"));
	});
</script>
