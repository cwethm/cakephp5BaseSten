<div id="updateDictionaryLanguagesIndex"><?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
?> 
<?php 
	$this->Paginator->options(['model' => 'Languages']);
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
?>
			
	<table class="table table-bordered table-condensed table-hover table-sm" id="languages-side-list" style="width:100%;">
		<thead>
		<tr>
			<th class="psorting"><?php echo  __('id'); ?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('Languages.name', __('Name'));?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('Languages.abbreviation', __('Abbreviation'));?></th>
			<?php
				if($this->UserAuth->HP( 'Languages', 'edit')) 
				{?>  
			<th class=""><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($languages as $entry): ?>
		<tr>
			<td><?= $entry->id ?></td>
			<td><?= $entry->name ?></td>
			<td><?= $entry->abbreviation ?></td>
			<?php
				if($this->UserAuth->HP( 'Languages', 'edit')) 
				{?>  
					<td class="actions">
					  <div class="btn-group">
						<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
						   <?= __('⚙') ?>
						</button>
							<div class="dropdown-menu">
							<?= $this->Html->link(__('Edit'), ['controller' => 'Languages', 'action' => 'edit', $entry->id], [ 'class'=>'btn actionlink dropdown-item', 'escape'=>false]) ?>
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
if(!empty($languages)) 
{
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of languages')]);
}
?>