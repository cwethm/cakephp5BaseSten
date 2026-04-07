<tr class="d-flex" data-item-id="<?php echo $linguisticDescription->id; ?>"> 
	<td style="" class="bseditable d-none" data-item-id="<?php echo $linguisticDescription->id; ?>"><?php echo $linguisticDescription->id; ?></td>
		<td class="bseditable col-4" data-item-id="<?php echo $linguisticDescription->id; ?>" data-field-val="<?php echo $linguisticDescription->lemon_attribute_id; ?>"><?= h($linguisticDescription->lemon_attribute->name) ?></td> 
	<td class="bseditable col-7" data-valueseturl='<?= $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>' data-item-id="<?php echo $linguisticDescription->id; ?>" data-field-pair-master="<?php echo $linguisticDescription->lemon_attribute_id; ?>" data-canonical-item-id="<?= $linguisticDescription->lexical_entry->canonical_form->id ?>" data-translated-item-id="<?= $linguisticDescription->lexical_entry->translateable_as_form->id ?>" ><?= h($linguisticDescription->value) ?></td>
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
				<?= $this->Form->button('i:pen', ['class'=>'btn btn-primary btn-ld-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myLdModal', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$linguisticDescription->id, 'data-appendtable'=>'.table-linguistic-description-table', 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$linguisticDescription->id.']', 'data-updateaction'=>'update', 'data-lemon-id'=>$linguisticDescription->lemon_attribute_id, 'data-form-id'=>$linguisticDescription->form_id, 'data-valueseturl'=> $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ])]) ?>
			</div>
		</div>
	</td>
	<?php
	}
?> 
 </tr>