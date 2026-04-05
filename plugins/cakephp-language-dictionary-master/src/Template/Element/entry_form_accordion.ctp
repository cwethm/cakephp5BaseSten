<?php
/** *****************************************
/* main template for editing lexical_entries
/* divided into sub-templates in the tabs
/**/
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>
<div class="row">
<div class="col col-xs-6 col-lg-4"><?php
	echo $this->Form->button('i:plus add new form', ['class'=>'btn btn-success btn-plus-form', 'data-bs-target'=>'#myModal', 'data-table-name'=>'LanguageDictionary/forms' , 'data-item-id'=> $lexicalEntry->id, 'data-entry-id'=> $lexicalEntry->id, 'data-bs-toggle'=>'modal', 'data-appendtable'=>'form-container', 'data-updateaction'=>'addnew']);
?>
</div>
<div class="col col-xs-6 col-lg-8">
	<div class="wordsaveddiv">&nbsp;</div>
</div>
</div>  
<div id="form-container">
	<?php
	if(!EMPTY($lexicalEntry->forms) && count($lexicalEntry->forms)>0)
	{ ?>
		<div class="accordion" id="accordionForms">
		<?php
		foreach($lexicalEntry->forms as $form)
		{
//			if($form->form_type !== 'canonical')
//			{?>
			  <div class="card item-row-div" data-item-id="<?php echo $form->id; ?>">
				<div class="card-header" id="headingForm<?php echo $form->id; ?>">
				  <span class="mb-0">
					<button class="btn btn-link btn-block" type="button" data-bs-toggle="collapse" href="#collapseForm<?php echo $form->id; ?>" aria-expanded="true" aria-controls="<?php echo $form->id; ?>">
					<span><?= $this->Html->icon('caret-down') ?></span>
				  <?php
					if($form->form_type !== 'translateable_as' && $form->form_type !== 'canonical' && $this->UserAuth->isAdmin())
					{
						echo $this->Html->link('i:trash', [ 'controller' => 'Forms', 'action' => 'ajax-delete', $form->id], ['class'=>'btn-form-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$form->id, 'data-table-name'=>'language-dictionary/forms', 'style'=>'display:inline;']);
					}
					else
					{
						echo $this->Html->badge($this->Html->icon('lock'), null, ['class'=>'bg-danger']);
					}
				  ?>
						<?php echo $form->form_type; ?>
					</button>
				  </span>
				</div>

				<div id="collapseForm<?php echo $form->id; ?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordionForms">
				  <div class="card-body p-2">
					<?php
						echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus-form-properties', 'data-bs-target'=>'#myModal', ''=>'', 'data-item-id'=> $form->id, 'data-form-id'=> $form->id, 'data-bs-toggle'=>'modal', 'data-appendtable'=>'.form-prop-table[data-form-id=\''.$form->id.'\']', 'data-updateaction'=>'addnew']);
					?>
					<!-- -->
			<div class="container-fluid m-0 p-0">
	
<table class="table table-striped table-bordered table-condensed table-hover form-form-table table-sm" data-form-id="<?php echo $form->id; ?>" data-modal-target="#myModal">
				  <thead class="usagethead">
					<tr class="d-flex"> 
					<th class="bseditable d-none" data-field-name="Form[id]" data-field-type="hidden"> </th> 
					<th class="psorting bseditable col-3" data-field-type="select" data-field-name="Forms[language_id]"><?php echo $this->Paginator->sort('Form.language_id', __('language'));?></th> 
					<th class="psorting bseditable col-3" data-field-type="select" data-field-name="Forms[form_type]"><?php echo $this->Paginator->sort('Form.form_type', __('Form_type'));?></th> 
					<th class="psorting bseditable col-4" data-field-type="readonly" data-field-name="Forms[written_representation]"><?php echo $this->Paginator->sort('Form.written_representation', __('written_representation'));?></th> 
						<?php
							if($this->UserAuth->HP( 'Forms', 'edit')) 
							{?>  
						<th class="actions col-1"><?= __('⚙') ?></th>
							<?php
							}
						?>
					</tr>
				  </thead>
					<tr class="d-flex"> 
					    <td class="bseditable d-none" data-field="Form[id]" data-item-id="<?php echo $form->id; ?>"><?php echo $form->id; ?></td>
						<td data-form-id="$form->id" data-editable="true" class="bseditable col-3" data-field-type="select"  data-field="Form[language_id]" data-field-pair-master="27"  data-item-id="<?php echo $form->id; ?>" data-field-val="<?php echo $form->language_id; ?>"><?= h($form->language->name) ?></td> 
						<td data-form-id="$form->id" data-editable="true" class="bseditable col-3" data-field-type="select"  data-field="Form[form_type]" data-field-pair-master="26"  data-item-id="<?php echo $form->id; ?>"><?= h($form->form_type) ?></td> 
						<td class="col-4 bseditable"data-field-type="readonly" data-field="Form[written_representation]"><?= h($form->written_representation) ?></td> 
							<?php
								if($this->UserAuth->HP( 'Forms', 'edit'))
								{?>  
								<td class="actions col-1">
								  <div class="btn-group">
									<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
									   <?= __('⚙') ?>
									</button>
									<div class="dropdown-menu">
										<?php 
//											echo $this->Html->link(__('Delete'), [ 'controller' => 'Forms', 'action' => 'ajax-delete', $prop->id], ['class'=>'btn-form-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$form->id, 'data-table-name'=>'language-dictionary/forms']); 
										?>
										<?= $this->Form->button('i:pen', ['class'=>'btn btn-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myModal', 'data-written-val'=>$form->written_representation,  'data-form-type-val'=>$form->form_type, 'data-item-id'=>$form->id, 'data-updateaction'=>'update', 'data-appendtable'=>'.form-form-table', 'data-updaterow'=>'.bseditable[data-field=Form[forms_type]][data-item-id='.$form->id.']', 'data-table-name'=>'LanguageDictionary/forms/edit', 'data-action-url'=>'/language-dictionary/forms/ajax-save/'.$form->id, 'data-form-id'=>$form->id, 'data-has-canonical'=>!EMPTY($lexicalEntry->canonical_form->id)]) ?>
									</div>
								  </div>
								</td>
								<?php
								}
							?> 
					</tr>
				</table>
				<table class="table table-striped table-bordered table-condensed table-hover form-prop-table table-sm" data-form-id="<?php echo $form->id; ?>" data-modal-target="#myModal">
				  <thead class="usagethead">
					<tr class="d-flex"> 
					<th class="bseditable d-none" data-field-name="LinguisticDescriptions[id]" data-field-type="hidden"> </th> 
					<th class="psorting bseditable col-4" data-field-type="readonly" data-field-name="LinguisticDescriptions[lemon_attribute_id]"><?php echo $this->Paginator->sort('LemonAttributes.name', __('Attribute Name'));?></th> 
					<th class="psorting bseditable col-7" data-field-type="select" data-field-name="LinguisticDescriptions[value]"><?php echo $this->Paginator->sort('LemonProperties.value', __('value'));?></th> 
						<?php
							if($this->UserAuth->HP( 'Words', 'edit')) 
							{?>  
						<th class="actions col-1"><?= __('⚙') ?></th>
							<?php
							}
						?>
					</tr>
				  </thead>
					<?php
							$hideopts = "";
						if(!EMPTY($form->linguistic_descriptions))
						{
						foreach($form->linguistic_descriptions as $prop)
						{
							$hideopts .= "$('#linguisticdescriptions-lemon-attribute-id').find('option[value=".$prop->lemon_attribute_id."]').addClass('hide".$form->id."');";
						?> 

				<tr class="d-flex" data-item-id="<?php echo $prop->id; ?>"> 
					<td class="bseditable d-none" data-field="LinguisticDescriptions[id]" data-item-id="<?php echo $prop->id; ?>"><?php echo $prop->id; ?></td>
						<td class="bseditable col-4" data-field="LinguisticDescriptions[lemon_attribute_id]" data-prop-id="<?php echo $prop->id; ?>" data-field-val="<?php echo $prop->lemon_attribute_id; ?>" data-field-show-val="<?php echo $prop->lemon_attribute->name; ?>" data-item-id="<?php echo $prop->id; ?>"><?= h($prop->lemon_attribute->name) ?></td> 
					<td class="bseditable col-7" data-field="LinguisticDescriptions[value]" data-prop-id="<?php echo $prop->id; ?>" data-field-pair-master="<?php echo $prop->lemon_attribute_id; ?>" data-item-id="<?php echo $prop->id; ?>"><?= h($prop->value) ?></td>
							<?php
								if($this->UserAuth->HP( 'LinguisticDescriptions', 'edit')) 
								{?>  
								<td class="actions col-1">
								  <div class="btn-group">
									<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
									   <?= __('⚙') ?>
									</button>
									<div class="dropdown-menu">
										<?php 
											echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $prop->id], ['class'=>'btn-form-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$prop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
										?>
										<?= $this->Form->button('i:pen', ['class'=>'btn btn-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myModal', 'data-item-id'=>$prop->id, 'data-updateaction'=>'update', 'data-appendtable'=>'.form-prop-table', 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$prop->id.']', 'data-table-name'=>'LanguageDictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$prop->id, 'data-lemon-id'=>$prop->lemon_attribute_id, 'data-form-id'=>$prop->form_id,]) ?>
									</div>
								  </div>
								</td>
								<?php
								}
							?> 
							</tr>
							<?php
						}
						}
					?>
					</table>
				  </div>
					<script>
						$(document).ready(function() {
							<?php
								echo $hideopts;
							?>
						});
					</script>
				  </div>
				</div>
			  </div>
			<?php
			//}
		}?>
		</div>
		<?php
	}  ?>
</div>
<script>
$(document).ready(function() {
		$(".btn-form-delete[data-bs-target='delete']").one('click', function(event) {
			event.preventDefault(); 
			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
			{
				deleteItem(this);
			}
			else
			{
				return false;
			}
		}); 
	$(".btn-plus-form-properties[data-bs-target='#myModal']").click(function(event) {
			event.preventDefault(); 
			var thisbtn = $(this);
			$('#linguisticdescriptions-form-id').val(thisbtn.data('form-id'));
			var modalBody = $('<div id="modalContent"></div>');
			$('#linguisticdescriptions-lemon-attribute-id').find('option').show();
			$('#linguisticdescriptions-lemon-attribute-id').find('option.hide'+thisbtn.data('form-id')).hide();
			  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/linguistic-descriptions/add" method="post" data-updateaction="addnew" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');
			$('.linguistic-descriptions-input').closest('div.searchBlock').clone(true,true).appendTo(modalForm);
	 
			modalBody.append(modalForm);
			$('.modal-body').html(modalBody);
	});
	
	$(".btn-edit-form-fields[data-bs-target='#myModal']").click(function(event) {
			event.preventDefault(); 
			var thisbtn = $(this);
			$('#forms-lexical-entries-id').val(thisbtn.data('form-id'));
			var modalBody = $('<div id="modalContent"></div>');
			$('#forms-form_type').find('option').show();
			$('#forms-form_type').find('option.hide'+thisbtn.data('form-id')).hide();
			  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/forms/ajax-save" id="edit_form_modal" method="post" data-updateaction="update" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');
			$('.form-input').closest('div.searchBlock').clone(true,true).appendTo(modalForm);
	 
			modalBody.append(modalForm);
////		    $('.modal-title').html(modalHeader);
			$('.modal-body').html(modalBody);
			var mheader = $('window').find('h4[class="modal-title"][id="myModalTitle"]');
			var mtitle = 'edit '+thisbtn.data('written-val')+'`s '+thisbtn.data('form-type-val')+' form';
			mheader.html(mtitle);
			
		<?php
			if(!EMPTY($lexicalEntry->canonical_form->id))
			{?>
				$(".form-group select[name='Form[form_type]'] option[value='canonical']").addClass('hide');
			<?php
			}
		?>
	});
	$('#accordionForms').collapse({
	  toggle: false
	});
});
</script>
