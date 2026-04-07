<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Scheduled Emails');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Schedule Email', true), ['controller'=>'UserEmails', 'action'=>'send'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
			<?php echo $this->Html->link(__('Sent Emails', true), ['controller'=>'UserEmails', 'action'=>'index'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body p-0">
		<?php echo $this->element('../ScheduledEmails/all_scheduled_emails');?>
	</div>
</div>