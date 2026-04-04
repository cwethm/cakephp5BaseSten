<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $languages
 */
?>
<div class='container-fluid'>
	<div class="row">
		<nav class="col-lg-3 col-md-4" id="actions-sidebar">
			<ul class="side-nav">
				<li class="heading"><?= __('Actions') ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('New Language'), ['action' => 'add']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
			</ul>
		</nav>
		<div class="lexicalEntries form col-lg-9 col-md-8 content">
			<h3><?= __('Languages') ?></h3>
			<table cellpadding="0" cellspacing="0">
				<thead>
					<tr>
						<th scope="col"><?= $this->Paginator->sort('id') ?></th>
						<th scope="col"><?= $this->Paginator->sort('name') ?></th>
						<th scope="col"><?= $this->Paginator->sort('abbreviation') ?></th>
						<th scope="col"><?= $this->Paginator->sort('letters') ?></th>
						<th scope="col"><?= $this->Paginator->sort('keyboard_characters') ?></th>
						<th scope="col"><?= $this->Paginator->sort('created') ?></th>
						<th scope="col"><?= $this->Paginator->sort('modified') ?></th>
						<th scope="col" class="actions"><?= __('Actions') ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($languages as $language): ?>
					<tr>
						<td><?= $this->Number->format($language->id) ?></td>
						<td><?= h($language->name) ?></td>
						<td><?= h($language->abbreviation) ?></td>
						<td><?= h($language->letters) ?></td>
						<td><?= h($language->keyboard_characters) ?></td>
						<td><?= h($language->created) ?></td>
						<td><?= h($language->modified) ?></td>
						<td class="actions">
							<?= $this->Html->link(__('View'), ['action' => 'view', $language->id]) ?>
							<?= $this->Html->link(__('Edit'), ['action' => 'edit', $language->id]) ?>
							<?php // echo $this->Form->postLink(__('Delete'), ['action' => 'delete', $language->id], ['confirm' => __('Are you sure you want to delete # {0}?', $language->id)]); ?>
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
	</div>
</div>
