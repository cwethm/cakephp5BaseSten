<div class="card bg-light">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('All Users');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Add User', true), ['action'=>'addUser'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body p-0">
		<?php echo $this->element('../Users/all_users');?>
	</div>
</div>