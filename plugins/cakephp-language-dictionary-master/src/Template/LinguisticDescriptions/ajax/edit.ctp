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
<tr data-item-id="<?php echo $linguisticDescription->id; ?>" class=""> 
	<td class="bseditable d-none" data-field="LinguisticDescriptions[id]" data-item-id="<?php echo $linguisticDescription->id; ?>"><?php echo $linguisticDescription->id; ?></td>
		<td class="bseditable col-4" data-field="LinguisticDescriptions[lemon_attribute_id]" data-prop-id="<?php echo $linguisticDescription->id; ?>" data-field-val="<?php echo $linguisticDescription->lemon_attribute_id; ?>" data-field-show-val="<?php echo $linguisticDescription->lemon_attribute->name; ?>" data-item-id="<?php echo $linguisticDescription->id; ?>"><?= h($linguisticDescription->lemon_attribute->name) ?></td> 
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
						// echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $linguisticDescription->id], ['confirm' => __('Are you sure you want to delete # {0}?', $linguisticDescription->id),  'class'=>'btn', 'data-target'=>'delete', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'LanguageDictionary/linguistic-descriptions']); 
						echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $linguisticDescription->id], [ 'class'=>'btn-ld-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$linguisticDescription->id, 'data-form-id'=>$linguisticDescription->form_id, 'data-attribute-id'=>$linguisticDescription->lemon_attribute_id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
					?> 
									<?= $this->Form->button('i:pen', ['class'=>'btn btn-success btn-ld-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myLdModal', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$linguisticDescription->id, 'data-appendtable'=>$appendtable, 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$linguisticDescription->id.']', 'data-updateaction'=>'update', 'data-lemon-id'=>$linguisticDescription->lemon_attribute_id, 'data-form-id'=>$linguisticDescription->form_id, ]) ?>
				</div>
			</div>
		</td>
		<?php
		}
	?> 
<script>
	$(document).ready(function() {
		/** / trying generic bs edit /**/
//		$(document).on("click", ".btn-ld-delete[data-bs-target='delete']", function(event) {
//			event.preventDefault(); 
//			var formid = $(this).data('form-id');
//			var lemonid = $(this).data('attribute-id');
//			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
//			{
//				deleteItem(this);
//				$(".hide"+formid+"[value='"+lemonid+"']").removeClass("hide"+formid);
//			}
//			else
//			{
//				return false;
//			}
//		});
	});
</script>
</tr>
