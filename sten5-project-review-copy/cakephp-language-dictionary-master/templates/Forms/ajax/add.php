<?php
/** /
/*
/*
/**/
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>
<div class="card accordion row">
                      <div class="card-header accordion-header col-12  m-0 p-0">
                            <a class="btn accordion-button p-0 m-0" data-bs-toggle="collapse" href="#shelf-form-form_type-<?= $form->id; ?>"> 
                                <h5 class="m-1">
                                    <span class="badge bg-primary m-1"><?= $form->language->name; ?></span> 
                                    <?= $form->form_type; ?> Form = <?= $form->written_representation; ?>
                                </h5>
                            </a>
                      </div>
                      <div id="shelf-form-form_type-<?= $form->id; ?>" class="collapse" data-bs-parent="#form-accordion">
                        <div class="card-body">
                          <!-- // add table for current form... written_representation, form_type, and linguistic-descriptions -->
                          <table class="table table-striped table-bordered table-condensed table-hover table-sm table-linguistic-form-table" id="linguistic-forms-edit-table" data-modal-target="#myFormsModal">
	                          <thead>
		                        <tr class="d-none"> 
			                        <th class="bseditable d-none" data-field-name="id" data-field-type="hidden">&nbsp;</th> 
			                        <th class="psorting col-4" data-field-type="readonly">Field Name</th> 
			                        <th class="psorting bseditable col-7">Value</th> 
		                        </tr>
                           </thead>
	                        <tbody>
		                        <tr>
			                        <td class="bseditable d-none" data-bs-field-name="id" data-bs-field-type="hidden" data-bs-value="<?php echo $form->id; ?>">&nbsp;</td> 
			                        <td class="col-4" data-field-bs-type="readonly" data-bs-field-name="written_representation">written_representation</td> 
			                        <td class="bseditable col-7" data-field-bs-type="readonly" data-bs-field-name="written_representation"><?= $form->written_representation; ?></td> 
		                        </tr>
		                        <tr>
			                        <td class="bseditable d-none" data-bs-field-name="id" data-bs-field-type="hidden" data-bs-value="<?php echo $form->id; ?>">&nbsp;</td> 
			                        <td class="col-4" data-field-bs-type="readonly" data-bs-field-name="form_type">form_type</td> 
			                        <td class="bseditable col-7" data-field-bs-type="readonly" data-bs-field-name="form_type"><?= $form->form_type; ?></td> 
		                        </tr>
		                        <tr>
			                        <td class="bseditable d-none" data-bs-field-name="id" data-bs-field-type="hidden" data-bs-value="<?php echo $form->id; ?>">&nbsp;</td> 
			                        <td class="col-4" data-field-bs-type="readonly" data-bs-field-name="language_id">language</td> 
			                        <td class="bseditable col-7" data-field-bs-type="readonly" data-bs-field-name="language_id" data-bs-value="<?php echo $form->language_id; ?>"><?= $form->language->name; ?></td> 
		                        </tr>
	                        </tbody>
                        </table>

<table class="table table-striped table-bordered table-condensed table-hover table-sm table-linguistic-description-table" id="linguistic-forms-descriptions-edit-table-<?= $form->id; ?>" data-modal-target="#myFormsModal">
	  <thead>
		<tr class="table-success"">
		    <th colspan="4">LinguisticDescriptions of form     
		        <button 
                    class="btn btn-success btn-plus-linguistic-description float-end"
                    data-bs-target='#myLdModal'
                    data-table-name='LanguageDictionary/linguistic-descriptions' 
                    data-item-id='<?= $form->id; ?>' 
                    data-appendtable='linguistic-forms-descriptions-edit-table-<?= $form->id; ?>' 
                    data-bs-toggle='modal'
                    data-updateaction='addnew'
                    data-lexical-entry-id='<?= $form->lexical_entry->id; ?>'
                    data-form-id='<?=  $form->id; ?>'
                 >
                    <i class="fa fa-plus"></i>
                    add field
                </button>
            </th>
		</tr>
		<tr class=""> 
			<th class="bseditable d-none" data-field-name="id" data-field-type="hidden">&nbsp;</th> 
			<th class="psorting bseditable col-4" data-field-type="readonly" data-field-name="LinguisticDescriptions[lemon_attribute_id]"><?php echo $this->Paginator->sort('LemonAttributes.name', __('Attribute Name'));?></th> 
			<th class="psorting bseditable col-7" data-field-type="select" data-field-name="LinguisticDescriptions[value]"><?php echo $this->Paginator->sort('LinguisticDescriptions.value', __('value'));?></th> 
			<?php
				if($this->UserAuth->HP( 'Forms', 'edit')) 
				{?>  
			<th class="actions col-1"><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
   </thead>
	<tbody>
		<?php
		    if(!EMPTY($form->linguistic_descriptions))
		    {
					$hideoption = "";
		        foreach($form->linguistic_descriptions as $fromprop):
		        
		?>

		<?php 
			$hideoption .= "$('#linguisticdescriptions-lemon-attribute-id').find('option[value=".$fromprop->lemon_attribute_id."]').addClass('hide".$form->lexical_entry->canonical_form->id."');";
		?>
			<tr class="" data-item-id="<?php echo $fromprop->id; ?>"> 
                <td style="" class="bseditable d-none" data-item-id="<?php echo $fromprop->id; ?>"><?php echo $fromprop->id; ?></td>
	                <td class="bseditable col-4" data-item-id="<?php echo $fromprop->id; ?>" data-field-val="<?php echo $fromprop->lemon_attribute_id; ?>"><?= h($fromprop->lemon_attribute->name) ?></td> 
                <td class="bseditable col-7" data-valueseturl='<?= $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>' data-item-id="<?php echo $fromprop->id; ?>" data-field-pair-master="<?php echo $fromprop->lemon_attribute_id; ?>" data-canonical-iten-id="<?= $form->lexical_entry->canonical_form->id; ?>" data-translated-iten-id="<?= $form->lexical_entry->translateable_as_form->id; ?>" ><?= h($fromprop->value) ?></td>
                <?php
					if($this->UserAuth->HP( 'LemonProperties', 'edit')) 
					{?>  
					<td class="actions col-1">
					  <div class="btn-group">
						<button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown">
						   <?= __('⚙') ?>
						</button>
							<div class="dropdown-menu">
							<?php
									// echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $fromprop->id], ['confirm' => __('Are you sure you want to delete # {0}?', $fromprop->id),  'class'=>'btn', 'data-bs-target'=>'delete', 'data-item-id'=>$fromprop->id, 'data-table-name'=>'LanguageDictionary/linguistic-descriptions']); 
								echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $fromprop->id], [ 'class'=>'btn-ld-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$fromprop->id, 'data-form-id'=>$fromprop->form_id, 'data-attribute-id'=>$fromprop->lemon_attribute_id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
								?> 

								<?= $this->Form->button('i:pen', ['class'=>'btn btn-primary btn-ld-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myLdModal', 'data-item-id'=>$fromprop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$fromprop->id, 'data-appendtable'=>'.table-linguistic-description-table', 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$fromprop->id.']', 'data-updateaction'=>'update', 'data-lemon-id'=>$fromprop->lemon_attribute_id, 'data-form-id'=>$fromprop->form_id, 'data-valueseturl'=> $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ])]) ?>
							</div>
						</div>
					</td>
					<?php
					}
				?> 
			 </tr>
		<?php 
		    endforeach; 
		    }
		?>
	</tbody>
</table>

                        </div>
                      </div>
                    </div>
<script>
$(document).ready(function(e) {
});
</script>
