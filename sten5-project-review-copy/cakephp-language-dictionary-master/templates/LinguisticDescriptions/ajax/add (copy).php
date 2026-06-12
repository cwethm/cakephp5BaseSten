<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $linguisticDescription
 */
	$this->Html->templates([
		'icon' => '<i class="fa fa-{{type}}"></i>'
	]);
?>
<?php // echo $linguisticDescription->value; ?>
<tr data-item-id="<?php echo $linguisticDescription->id; ?>" class="d-flex"> 
	<td class="bseditable d-none" data-field="LinguisticDescriptions[id]" data-item-id="<?php echo $linguisticDescription->id; ?>"><?php echo $linguisticDescription->id; ?></td>
		<td class="bseditable col-4" data-field="LinguisticDescriptions[lemon_attribute_id]" data-prop-id="<?php echo $linguisticDescription->id; ?>" data-field-val="<?php echo $linguisticDescription->lemon_attribute_id; ?>" data-field-show-val="<?php echo $new_attribute->name; ?>" data-item-id="<?php echo $linguisticDescription->id; ?>"><?= h($new_attribute->name) ?></td> 
<td style="text-align:center;" class="bseditable col-7" data-field="LinguisticDescriptions[value]" data-prop-id="<?php echo $linguisticDescription->id; ?>" data-field-pair-master="<?php echo $linguisticDescription->lemon_attribute_id; ?>" data-item-id="<?php echo $linguisticDescription->id; ?>"><?php echo $linguisticDescription->value; ?></td>
<?php
		if($this->UserAuth->HP( 'LemonProperties', 'edit')) 
		{?>  
		<td class="actions col-1">
		  <div class="btn-group">
			<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
			   <?= __('⚙') ?>
			</button>
				<div class="dropdown-menu">
					<?php
						// echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $linguisticDescription->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescription->id),  'class'=>'btn', 'data-bs-target'=>'delete', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'LanguageDictionary/linguistic-descriptions']); 
						echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $linguisticDescription->id], [ 'class'=>'btn-ld-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$linguisticDescription->id, 'data-form-id'=>$linguisticDescription->form_id, 'data-attribute-id'=>$linguisticDescription->lemon_attribute_id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
					?> 
					<?= $this->Form->button('i:pen', ['class'=>'btn btn-primary btn-ld-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myLdModal', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$linguisticDescription->id, 'data-appendtable'=>'canonical-linguistic-description-table', 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$linguisticDescription->id.']', 'data-updateaction'=>'update', 'data-lemon-id'=>$linguisticDescription->lemon_attribute_id, 'data-form-id'=>$linguisticDescription->form_id, ]) ?>
				</div>
			</div>
		</td>
		<?php
		}
	?> 
<script>
	$(document).ready(function() {
		/** / trying generic bs edit /**/
		$(".btn-edit[data-target='#myModal'][data-item-id='<?php echo $linguisticDescription->id; ?>']").click(function(e) {
				e.preventDefault();
				
				var thisrow = $(this);
				var urlTarget = $(thisrow).data('action-url');
				var appendtable = $(thisrow).data('appendtable');
			   var columnHeadings = $(this).closest('table').find("thead tr th.bseditable").map(function() {
						 return $(this).text();
					  }).get();
			   var columnFieldNames = $(this).closest('table').find("thead tr th.bseditable").map(function() {
				   if($(this).data('field-name'))
				   {
						 return $(this).data('field-name');
				   }
				   else
				   {
						 return $(this).text();
				   }
					  }).get();
			   var columnFieldType = $(this).closest('table').find("thead tr th.bseditable").map(function() {
				   if($(this).data('field-type'))
				   {
						 return $(this).data('field-type');
				   }
				   else
				   {
					   return 'text';
				   }
					  }).get();
			   var columnFieldPairMaster = $(this).closest('tr').find("td.bseditable").map(function() {
				   if($(this).data('field-pair-master'))
				   {
						 return $(this).data('field-pair-master');
				   }
				   else
				   {
					   return 0;
				   }
					  }).get();
			   //columnHeadings.pop();
			   var columnValues = $(this).closest('tr').find('td.bseditable').map(function() {
				   if($(this).data('field-val'))
				   {
						 return $(this).data('field-val');
				   }
				   else
				   {
					   return $(this).text();
				   }
			   }).get();
			   var columnShowVals = $(this).closest('tr').find('td.bseditable').map(function() {
				   if($(this).data('field-show-val'))
				   {
						 return $(this).data('field-show-val');
				   }
				   else
				   {
					   return $(this).text();
				   }
			   }).get();
		  var modalBody = $('<div id="modalContent"></div>');
		  var modalForm = $('<form role="form" name="modalForm" action="'+urlTarget+'" method="post" data-updateaction="'+$(thisrow).data('updateaction')+'" data-appendtable="'+appendtable+'" data-item-id="'+$(thisrow).data('item-id')+'" data-lemon-id="'+$(thisrow).data('lemon-id')+'" data-form-id="'+$(thisrow).data('form-id')+'"></form>');
		  var formGroup = $('<div class="form-group"></div>');
		  $.each(columnHeadings, function(i, columnHeader) {
			   formGroup.append('<label for="'+columnFieldNames[i]+'">'+columnHeader+'</label>');
			   switch(columnFieldType[i])
			   {
				   case 'hidden':
					var inputfield = '<input type="hidden" class="form-control" name="'+columnFieldNames[i]+'" class="" value="'+columnValues[i]+'" />';
					formGroup.append(inputfield); 
					break;
				   case 'text':
					var inputfield = '<input class="form-control" name="'+columnFieldNames[i]+'" class="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" />';
					formGroup.append(inputfield); 
					break;
				   case 'readonly':
					var inputfield = '<input type="hidden" class="form-control" name="'+columnFieldNames[i]+'" class="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" readonly="readonly" />';
					inputfield += '<h4>'+columnShowVals[i]+'</h4>';
					formGroup.append(inputfield); 
					break;
				   case 'select':
					var inputfield = '<select class="form-control '+$(thisrow).data('item-id')+columnFieldNames[i].replace(/([^a-z0-9]+)/gi, '-')+'" name="'+columnFieldNames[i]+'" /></select>';
					formGroup.append(inputfield);
					$('.'+$(thisrow).data('item-id')+columnFieldNames[i]).empty();
					$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>/'+columnFieldPairMaster[i]+'/'+columnValues[i], function( data ) {
					  $('.'+$(thisrow).data('item-id')+columnFieldNames[i].replace(/([^a-z0-9]+)/gi, '-')).append( data ); 
					});	
					break;
				   case 'default':
					var inputfield = '<input class="form-control" name="'+columnFieldNames[i]+'" id="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" />';
					formGroup.append(inputfield); 
			   }
		  });
		   modalForm.append(formGroup);
		  modalBody.append(modalForm);
		  $('.modal-body').html(modalBody);
		  /**/
		});
		$(".btn-ld-delete[data-target='delete'][data-item-id='<?php echo $linguisticDescription->id; ?>']").click(function(event) {
			event.preventDefault(); 
			var formid = $(this).data('form-id');
			var lemonid = $(this).data('attribute-id');
			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
			{
				deleteItem(this);
				$(".hide"+formid+"[value='"+lemonid+"']").removeClass("hide"+formid);
			}
			else
			{
				return false;
			}
		});
	});
</script>
</tr>
