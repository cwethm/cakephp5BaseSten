<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('All Email Signatures');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Add Signature', true), ['action'=>'add'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body p-0">
		<?php echo $this->element('../UserEmailSignatures/all_user_email_signatures');?>
	</div>
</div>