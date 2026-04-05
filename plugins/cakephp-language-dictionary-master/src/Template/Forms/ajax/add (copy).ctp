<?php
/** /
/*
/*
/**/
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>
<div class="card item-row-div" data-item-id="<?php echo $form->id; ?>">
<div class="card-header" id="headingForm<?php echo $form->id; ?>">
  <span class="mb-0">
	<button class="btn btn-link btn-block" type="button" data-toggle="collapse" data-target="#collapseForm<?php echo $form->id; ?>" aria-expanded="true" aria-controls="<?php echo $form->id; ?>">
	<span><?= $this->Html->icon('caret-down') ?></span>
		  <?php
			if($form->form_type !== 'translateable_as')
			{
				echo $this->Html->link('i:trash', [ 'controller' => 'Forms', 'action' => 'ajax-delete', $form->id], ['class'=>'btn-form-delete dropdown-item', 'data-target'=>'delete', 'data-item-id'=>$form->id, 'data-table-name'=>'language-dictionary/forms', 'style'=>'display:inline;']);
			}
			else
			{
				echo $this->Html->label($this->Html->icon('lock'), 'danger');
			}
		  ?>
		<?php echo $form->form_type; ?>
	</button>
  </span>
</div>

<div id="collapseForm<?php echo $form->id; ?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordionForms">
  <div class="card-body p-2">
	<?php
		echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus-form-properties', 'data-target'=>'#myModal', ''=>'', 'data-item-id'=> $form->id, 'data-form-id'=> $form->id, 'data-toggle'=>'modal', 'data-appendtable'=>'.form-prop-table[data-form-id=\''.$form->id.'\']', 'data-updateaction'=>'addnew']);
	?>
	<!-- -->
<table class="table table-striped table-bordered table-condensed table-hover form-prop-table table-sm" data-form-id="<?php echo $form->id; ?>" data-modal-target="#formPropModal">
  <thead class="usagethead">
	<tr class="d-flex"> 
	<th class="d-none" data-field-name="LinguisticDescriptions[id]" data-field-type="hidden"></td>
	<th class="psorting bseditable col-4" data-field-type="readonly" data-field-name="lemon_attribute_id"><?php echo $this->Paginator->sort('LemonAttributes.name', __('Attribute Name'));?></th> 
	<th class="psorting bseditable col-7" data-field-type="select" data-field-name="value"><?php echo $this->Paginator->sort('LemonProperties.value', __('value'));?></th> 
		<?php
			if($this->UserAuth->HP( 'Words', 'edit')) 
			{?>  
		<th class="actions col-1"><?= __('⚙') ?></th>
			<?php
			}
		?>
	</tr>
  </thead>
	<tr class="d-flex"> 
		<td class="d-none"></td>
		<td data-prop-id="" class="col-4">Written Representation</td> 
		<td data-prop-id="" class="col-7"><?= h($form->written_representation) ?></td> 
		<td class="col-1">&nbsp;</td>
	</tr>
	<?php
			$hideopts = "";
		if(!EMPTY($form->linguistic_descriptions))
		{
		foreach($form->linguistic_descriptions as $prop)
		{
			$hideopts .= "$('#linguisticdescriptions-lemon-attribute-id').find('option[value=".$prop->lemon_attribute_id."]').addClass('hide".$form->id."');";
		?> 

<tr data-item-id="<?php echo $prop->id; ?>" class="d-flex"> 
	<td class="bseditable d-none" data-field="LinguisticDescriptions[id]" data-item-id="<?php echo $prop->id; ?>"><?php echo $prop->id; ?></td>
	<td class="bseditable col-4" data-field="linguistic_descriptions_attribute_name" data-prop-id="<?php echo $prop->id; ?>" data-field-val="<?php echo $prop->lemon_attribute_id; ?>" data-field-show-val="<?php echo $prop->lemon_attribute->name; ?>" data-item-id="<?php echo $prop->id; ?>"><?= h($prop->lemon_attribute->name) ?></td> 
	<td class="bseditable col-7" data-field="linguistic_descriptions_value" data-prop-id="<?php echo $prop->id; ?>" data-field-pair-master="<?php echo $prop->lemon_attribute_id; ?>" data-field-val="<?php echo $prop->value; ?>" data-item-id="<?php echo $prop->id; ?>"><?= h($prop->value) ?></td> 
			<?php
				if($this->UserAuth->HP( 'LinguisticDescriptions', 'edit')) 
				{?>  
				<td class="actions col-1">
				  <div class="btn-group">
					<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
					   <?= __('⚙') ?>
					</button>
					<div class="dropdown-menu">
						<?php 
							echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $prop->id], [ 'class'=>'btn dropdown-item', 'data-target'=>'delete', 'data-item-id'=>$prop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
						?>
						<?= $this->Form->button('i:pen', ['class'=>'btn btn-edit dropdown-item', 'data-toggle'=>'modal', 'data-target'=>'#myModal', 'data-item-id'=>$prop->id, 'data-updateaction'=>'update', 'data-appendtable'=>'.form-prop-table', 'data-table-name'=>'LanguageDictionary/linguistic-descriptions', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$prop->id]) ?>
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
<script>
$(document).ready(function() {
		$(".btn-form-delete[data-target='delete'][data-item-id='<?php echo $form->id; ?>']").one('click', function(event) {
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
	$(".btn-plus-form-properties[data-target='#myModal'][data-item-id='<?php echo $form->id; ?>']").click(function(event) {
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
});
</script>
