<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $language
 */
?>
		<tr>
			<td><?= $language->id ?></td>
			<td><?= $language->name ?></td>
			<td><?= $language->abbreviation ?></td>
			<?php
				if($this->UserAuth->HP( 'Languages', 'edit')) 
				{?>  
					<td class="actions">
					  <div class="btn-group">
						<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
						   <?= __('⚙') ?>
						</button>
							<div class="dropdown-menu">
							<?= $this->Html->link(__('Edit'), ['controller' => 'Languages', 'action' => 'edit', $language->id], [ 'class'=>'btn actionlink dropdown-item', 'escape'=>false]) ?>
							</div>
						</div>
					</td>
				<?php
				}
			?>
		</tr> 