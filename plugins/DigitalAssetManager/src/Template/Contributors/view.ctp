<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $contributor
 */
?>
<div class="row">

	<div class="col col-lg-9">
    <h3><?= h($contributor->name) ?></h3>
    <table class="vertical-table">
        <tr>
            <th scope="row"><?= __('Name') ?></th>
            <td><?= h($contributor->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Id') ?></th>
            <td><?= $this->Number->format($contributor->id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($contributor->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($contributor->modified) ?></td>
        </tr>
    </table>
    <div class="row">
        <h4><?= __('Details') ?></h4>
        <?= $this->Text->autoParagraph(h($contributor->details)); ?>
    </div> 
	</div>
	<nav class="col col-lg-3 d-none d-lg-block" id="actions-sidebar">
		<ul class="side-nav">
			<li class="heading"><?= __('Actions') ?></li>
			<li><?= $this->Html->link(__('Edit Contributor'), ['action' => 'edit', $contributor->id]) ?> </li>
			<li><?= $this->Form->postLink(__('Delete Contributor'), ['action' => 'delete', $contributor->id], ['confirm' => __('Are you sure you want to delete # {0}?', $contributor->id)]) ?> </li>
			<li><?= $this->Html->link(__('List Contributors'), ['action' => 'index']) ?> </li>
			<li><?= $this->Html->link(__('New Contributor'), ['action' => 'add']) ?> </li> 
		</ul>
	</nav>
</div>
