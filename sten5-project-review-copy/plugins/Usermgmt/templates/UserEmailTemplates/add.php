<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Add Email Template');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Back', true), ['action'=>'index'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body">
		<?php echo $this->element('Usermgmt.ajax_validation', ['formId'=>'addTemplateForm', 'submitButtonId'=>'addTemplateSubmitBtn']);?>
		<?php echo $this->Form->create($userEmailTemplateEntity, ['id'=>'addTemplateForm']);?>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Template Name');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('UserEmailTemplates.template_name', ['type'=>'text', 'label'=>false, 'class'=>'form-control']);?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label"><?php echo __('Email Header');?></label>
			<div class="col">
				<?php
				if(strtoupper(DEFAULT_HTML_EDITOR) == 'TINYMCE') {
					echo $this->Tinymce->textarea('UserEmailTemplates.template_header', ['type'=>'textarea', 'label'=>false, 'class'=>'form-control'], ['skin'=>'oxide'], 'full');
				}
				else if(strtoupper(DEFAULT_HTML_EDITOR) == 'CKEDITOR') {
					echo $this->Ckeditor->textarea('UserEmailTemplates.template_header', ['type'=>'textarea', 'label'=>false, 'class'=>'form-control'], [], 'full');
				}?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label"><?php echo __('Email Footer');?></label>
			<div class="col">
				<?php
				if(strtoupper(DEFAULT_HTML_EDITOR) == 'TINYMCE') {
					echo $this->Tinymce->textarea('UserEmailTemplates.template_footer', ['type'=>'textarea', 'label'=>false, 'class'=>'form-control'], ['skin'=>'oxide'], 'full');
				}
				else if(strtoupper(DEFAULT_HTML_EDITOR) == 'CKEDITOR') {
					echo $this->Ckeditor->textarea('UserEmailTemplates.template_footer', ['type'=>'textarea', 'label'=>false, 'class'=>'form-control'], [], 'full');
				}?>
			</div>
		</div>

		<div class="row border-top pt-3">
			<div class="col">
				<?php echo $this->Form->Submit(__('Add Template'), ['class'=>'btn btn-primary', 'id'=>'addTemplateSubmitBtn']);?>
			</div>
		</div>

		<?php echo $this->Form->end();?>
	</div>
</div>