<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Change Password');?></h4>
	</div>

	<div class="card-body">
		<?php echo $this->Form->create($userEntity, ['novalidate'=>true]);?>

		<?php
		if(!$this->request->getSession()->check('UserAuth.SocialChangePassword')) {?>
			<div class="row mb-3">
				<label class="col-md-2 col-form-label required"><?php echo __('Old Password');?></label>
				<div class="col-md-6">
					<?php echo $this->Form->control('Users.oldpassword', ['type'=>'password', 'label'=>false, 'class'=>'form-control']);?>
				</div>
			</div>
		<?php
		}?>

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
				<?php echo $this->Form->Submit(__('Change Password'), ['class'=>'btn btn-primary', 'id'=>'changePasswordSubmitBtn']);?>
			</div>
		</div>

		<?php echo $this->Form->end();?>
	</div>
</div>