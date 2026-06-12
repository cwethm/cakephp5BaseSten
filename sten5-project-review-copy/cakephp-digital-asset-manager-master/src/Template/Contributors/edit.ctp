<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $contributor
 */
?>
<div class="row">
	<div class="col col-lg-9">
		<?= $this->Form->create($contributor) ?>
		<fieldset>
			<legend><?= __('Edit Contributor') ?></legend>
			<?php
				echo $this->Form->control('name');
				echo $this->Form->control('details');
			?>
		</fieldset>
		<?= $this->Form->button(__('Submit')) ?>
		<?= $this->Form->end() ?>
	</div>

	<nav class="col col-lg-3 d-none d-lg-block" id="actions-sidebar">
		<ul class="side-nav">
			<li class="heading"><?= __('Actions') ?></li>
			<li><?= $this->Form->postLink(
					__('Delete'),
					['action' => 'delete', $contributor->id],
					['confirm' => __('Are you sure you want to delete # {0}?', $contributor->id)]
				)
			?></li>
			<li><?= $this->Html->link(__('List Contributors'), ['action' => 'index']) ?></li> 
		</ul>
	</nav>
</div>