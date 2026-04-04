<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $language
 */
?>
<div class='container-fluid'>
	<div class="row">
		<nav class="col-lg-3 col-md-4" id="actions-sidebar">
			<ul class="side-nav">
				<li class="heading"><?= __('Actions') ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('List Languages'), ['action' => 'index']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('List Lexical Entries'), ['controller' => 'LexicalEntries', 'action' => 'index']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
				<li class="ui-state-default"><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
			</ul>
		</nav>
		<div class="languages form col-lg-9 col-md-8 content">
			<?= $this->Form->create($language) ?>
			<fieldset>
				<legend><?= __('Add Language') ?></legend>
				<?php
					echo $this->Form->control('name');
					echo $this->Form->control('abbreviation');
					echo $this->Form->control('letters');
					echo $this->Form->control('keyboard_characters');
					echo $this->Form->control('dictionaries._ids', ['options' => $dictionaries]);
				?>
			</fieldset>
			<?= $this->Form->button(__('Submit')) ?>
			<?= $this->Form->end() ?>
		</div>
	</div>
</div>
