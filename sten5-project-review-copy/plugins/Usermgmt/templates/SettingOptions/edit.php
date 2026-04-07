<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Edit Setting Option');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Back', true), ['action'=>'index'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body">
		<?php echo $this->element('Usermgmt.ajax_validation', ['formId'=>'editSettingOptionForm', 'submitButtonId'=>'editSettingOptionSubmitBtn']);?>
		<?php echo $this->Form->create($settingOptionEntity, ['id'=>'editSettingOptionForm']);?>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Title');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('SettingOptions.title', ['type'=>'text', 'label'=>false, 'class'=>'form-control']);?>
			</div>
		</div>

		<div class="row border-top pt-3">
			<div class="col">
				<?php echo $this->Form->Submit(__('Update Option'), ['class'=>'btn btn-primary', 'id'=>'editSettingOptionSubmitBtn']);?>
			</div>
		</div>

		<?php echo $this->Form->end();?>
	</div>
</div>