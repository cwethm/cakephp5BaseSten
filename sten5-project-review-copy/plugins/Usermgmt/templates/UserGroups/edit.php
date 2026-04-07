<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Edit User Group');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Back', true), ['action'=>'index', '?'=>['page'=>$this->UserAuth->getPageNumber()]], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body">
		<?php echo $this->element('Usermgmt.ajax_validation', ['formId'=>'editUserGroupForm', 'submitButtonId'=>'editUserGroupSubmitBtn']);?>
		<?php echo $this->Form->create($userGroupEntity, ['id'=>'editUserGroupForm', 'novalidate'=>true]);?>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Group Name');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('UserGroups.name', ['type'=>'text', 'label'=>false, 'class'=>'form-control']);?>
				<span class="tagline"><?php echo __('for ex. Business User');?></span>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label"><?php echo __('Parent Group');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('UserGroups.parent_id', ['type'=>'select', 'options'=>$parentGroups, 'label'=>false, 'class'=>'form-control']);?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label"><?php echo __('Description');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('UserGroups.description', ['type'=>'textarea', 'label'=>false, 'class'=>'form-control']);?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label"><?php echo __('New Registration Allowed?');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('UserGroups.is_registration_allowed', ['type'=>'checkbox', 'label'=>false, 'autocomplete'=>'off', 'class'=>'ms-0']);?>
			</div>
		</div>

		<div class="row border-top pt-3">
			<div class="col">
				<?php echo $this->Form->Submit(__('Save'), ['class'=>'btn btn-primary', 'id'=>'editUserGroupSubmitBtn']);?>
			</div>
		</div>

		<?php echo $this->Form->end();?>
	</div>
</div>