<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Change Password for').' '.$user['first_name'].' '.$user['last_name'];?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Back', true), ['action'=>'index', '?'=>['page'=>$this->UserAuth->getPageNumber()]], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body">
		<?php echo $this->element('Usermgmt.ajax_validation', ['formId'=>'changeUserPasswordForm', 'submitButtonId'=>'changeUserPasswordSubmitBtn']);?>
		<?php echo $this->Form->create($userEntity, ['id'=>'changeUserPasswordForm']);?>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('New Password');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('Users.password', ['type'=>'password', 'label'=>false, 'class'=>'form-control']);?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Confirm Password');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('Users.cpassword', ['type'=>'password', 'label'=>false, 'class'=>'form-control']);?>
			</div>
		</div>

		<div class="row border-top pt-3">
			<div class="col">
				<?php echo $this->Form->Submit(__('Change Password'), ['class'=>'btn btn-primary', 'id'=>'changeUserPasswordSubmitBtn']);?>
			</div>
		</div>

		<?php echo $this->Form->end();?>
	</div>
</div>