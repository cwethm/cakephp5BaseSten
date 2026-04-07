<div class="row">
	<div class="col col-lg-9">
		<h3><?= __('Contributors') ?></h3>
		<table cellpadding="0" cellspacing="0">
			<thead>
				<tr>
					<th scope="col"><?= $this->Paginator->sort('id') ?></th>
					<th scope="col"><?= $this->Paginator->sort('name') ?></th>
					<th scope="col"><?= $this->Paginator->sort('details') ?></th>
					<th scope="col"><?= $this->Paginator->sort('created') ?></th>
					<th scope="col"><?= $this->Paginator->sort('modified') ?></th>
					<th scope="col" class="actions"><?= __('Actions') ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($contributors as $contributor): ?>
				<tr>
					<td><?= $this->Number->format($contributor->id) ?></td>
					<td><?= h($contributor->name) ?></td>
					<td><?= h($contributor->details) ?></td>
					<td><?= h($contributor->created) ?></td>
					<td><?= h($contributor->modified) ?></td>
					<td class="actions">
						<?= $this->Html->link(__('View'), ['action' => 'view', $contributor->id]) ?>
						<?= $this->Html->link(__('Edit'), ['action' => 'edit', $contributor->id]) ?>
						<?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $contributor->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contributor->id)]) ?>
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
	
	<nav class="col col-lg-3 d-none d-lg-block" id="actions-sidebar">
		<ul class="side-nav">
			<li class="heading"><?= __('Actions') ?></li>
			<li><?= $this->Html->link(__('New Contributor'), ['action' => 'add']) ?></li> 
		</ul>
	</nav>
</div>