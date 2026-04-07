  <div class="card">
	<div class="card-header" id="headingForm<?php echo $form->id; ?>">
	  <span class="mb-0">
		<button class="btn btn-link btn-block" type="button" data-toggle="collapse" data-target="#collapseForm<?php echo $form->id; ?>" aria-expanded="true" aria-controls="<?php echo $form->id; ?>">
		<span><?= $this->Html->icon('caret-down') ?></span>
			<?php echo $form->form_type; ?>
		</button>
	  </span>
	</div>

	<div id="collapseForm<?php echo $form->id; ?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordionForms">
	  <div class="card-body">
		<?php
			echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus', 'data-target'=>'#myModal', ''=>'', 'data-item-id'=> $form->id, 'data-form-id'=> $form->id, 'data-toggle'=>'modal']);
		?>
		<!-- -->
	<table class="table table-striped table-bordered table-condensed table-hover form-prop-table" data-form-id="<?php echo $form->id; ?>" data-modal-target="#formPropModal">
	  <thead class="usagethead">
		<tr> 
			<th class="psorting"><?php echo $this->Paginator->sort('LemonAttributes.name', __('Attribute Name'));?></th> 
			<th class="psorting"><?php echo $this->Paginator->sort('LemonProperties.value', __('value'));?></th> 
			<?php
				if($this->UserAuth->HP( 'Words', 'edit')) 
				{?>  
			<th class="actions"><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
	  </thead>
		<tr> 
			<td data-prop-id="">Written Representation</td> 
			<td data-prop-id=""><?= h($form->written_representation) ?></td> 
			<td>&nbsp;</td>
		</tr>
		<?php
			if(!EMPTY($form->linguistic_descriptions))
			{
			foreach($form->linguistic_descriptions as $prop)
			{ ?>
				<tr> 
					<td class="bseditable" data-field="linguistic_descriptions_attribute_name" data-item-id="<?php echo $prop->id; ?>" data-prop-id="<?php echo $prop->id; ?>"><?= h($prop->lemon_attribute->name) ?></td> 
					<td class="bseditable" data-field="linguistic_descriptions_value" data-item-id="<?php echo $prop->id; ?>" data-prop-id="<?php echo $prop->id; ?>"><?= h($prop->value) ?></td> 

				<?php
					if($this->UserAuth->HP( 'LinguisticDescriptions', 'edit')) 
					{?>  
					<td class="actions">
					<?php 
							echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $prop->id], ['confirm' => __('Are you sure you want to delete # {0}?', $prop->id),  'class'=>'btn', 'data-target'=>'delete', 'data-item-id'=>$prop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
					?>
					<?= $this->Form->button('i:pen', [ 'class'=>'btn btn-edit', 'data-toggle'=>'modal', 'data-target'=>'#myModal', 'data-item-id'=>$prop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']) ?>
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
	</div>
  </div>