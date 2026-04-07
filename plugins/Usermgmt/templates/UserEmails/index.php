<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('All Sent Emails');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Send Email', true), ['action'=>'send'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
			<?php echo $this->Html->link(__('Scheduled Emails', true), ['controller'=>'ScheduledEmails', 'action'=>'index'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body p-0">
		<?php echo $this->element('../UserEmails/all_user_emails');?>
	</div>
</div>