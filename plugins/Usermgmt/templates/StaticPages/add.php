<div class="card">
	<div class="card-header d-flex justify-content-between">
		<h4 class="card-title"><?php echo __('Add Static Page');?></h4>

		<div class="card-toolbar d-flex align-items-center">
			<?php echo $this->Html->link(__('Back', true), ['action'=>'index'], ['class'=>'btn btn-secondary btn-sm me-2 mb-2']);?>
		</div>
	</div>

	<div class="card-body">
		<?php echo $this->element('Usermgmt.ajax_validation', ['formId'=>'addPageForm', 'submitButtonId'=>'addPageSubmitBtn']);?>
		<?php echo $this->Form->create($staticPageEntity, ['id'=>'addPageForm']);?>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Page Name');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('StaticPages.page_name', ['type'=>'text', 'label'=>false, 'class'=>'form-control']);?>
				<?php echo __('For ex. Contact Us, About Us');?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Url Name');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('StaticPages.url_name', ['type'=>'text', 'label'=>false, 'class'=>'form-control']);?>
				<?php echo __('For ex. contactus, contactus.html, aboutus, aboutus.html');?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label"><?php echo __('Page Title');?></label>
			<div class="col-md-6">
				<?php echo $this->Form->control('StaticPages.page_title', ['type'=>'text', 'label'=>false, 'class'=>'form-control']);?>
				<?php echo __('For ex. Your Contact Details');?>
			</div>
		</div>

		<div class="row mb-3">
			<label class="col-md-2 col-form-label required"><?php echo __('Page Content');?></label>
			<div class="col">
				<?php
				if(strtoupper(DEFAULT_HTML_EDITOR) == 'TINYMCE') {
					echo $this->Tinymce->textarea('StaticPages.page_content', ['type'=>'textarea', 'label'=>false, 'style'=>'height:800px', 'class'=>'form-control'], ['skin'=>'oxide'], 'full');
				}
				else if(strtoupper(DEFAULT_HTML_EDITOR) == 'CKEDITOR') {
					echo $this->Ckeditor->textarea('StaticPages.page_content', ['type'=>'textarea', 'label'=>false, 'style'=>'height:800px', 'class'=>'form-control'], [], 'full');
				}?>
			</div>
		</div>

		<div class="row border-top pt-3">
			<div class="col">
				<?php echo $this->Form->Submit(__('Add Page'), ['class'=>'btn btn-primary', 'id'=>'addPageSubmitBtn']);?>
			</div>
		</div>

		<?php echo $this->Form->end();?>
	</div>
</div>