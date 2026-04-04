<?php
	/** /
	//user the datalist plugin to populate lists from lemon_attribute table
	// might need a way to specify conditions to filter lists
	/**/
	$propfields = [14=>'grammaticalNumber', 15=>'person'];
	$valueoptions = [
			14=>[
				'singular'=>'singular','plural'=>'plural','other_values'=>'other_values' 
			],
			15=>[
				'first' =>'first',
				'second' =>'second',
				'third' => 'third',
				'whatt'=>'what properties will we add'
			]
	];
	?>
	
	<div id="form-container">
	<?php
	if(!EMPTY($lexicalEntry->forms) && count($lexicalEntry->forms)>1)
	{
		foreach($lexicalEntry->forms as $form)
		{
			if($form->form_type != 'canonical')
			{
				?>	
				<div class="item-row-div form-item">
					<div class="row">
						<div class="col col-xs-6 col-lg-6">
						<h3><?php echo $form->form_type; ?> </h3>
						</div>
						<div class="col col-xs-2 col-lg-2"><?php
							echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus btn-plus-form-properties', 'data-target'=>'#myModal', 'data-item-id'=> $form->id, 'data-form-id'=> $form->id, 'data-toggle'=>'modal']);
						?>
						<?php
							if($this->UserAuth->HP( 'Forms', 'edit')) 
							{?>  
							<td class="actions">
							
							<?php
								if(!EMPTY($lexicalEntry->canonical_form->id) && $lexicalEntry->canonical_form->id !== $form->id)
								{
									echo $this->Html->link(__('Delete'), [ 'controller' => 'Forms', 'action' => 'ajax-delete', $form->id], ['confirm' => __('Are you sure you want to delete # {0}?', $form->id),  'class'=>'btn', 'data-target'=>'delete', 'data-item-id'=>$form->id, 'data-table-name'=>'language-dictionary/forms']);
								}
							?>

							<?= $this->Html->link(__('Edit'), ['controller' => 'Forms', 'action' => 'edit', $form->id]) ?>
							</td>
							<?php
							}
						?> 
						</div>
						<div class="col col-xs-4 col-lg-4">
							<div class="wordsaveddiv">&nbsp;</div>
						</div>
					</div>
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
						<?php foreach ($form->linguistic_descriptions as $prop): ?>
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
						<?php endforeach; ?>
					</table>
				</div>
				<?php
			}
		}
	}
?>
</div>
<div class="modal fade" id="formPropModal" tabindex="-1" role="dialog" aria-labelledby="formPropModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"> <span aria-hidden="true" class="">×   </span><span class="sr-only">Close</span>

                </button>
                 <h4 class="modal-title" id="formPropModalLabel">Modal title</h4>

            </div>
            <div class="form-prop-modal-body"></div>
            <div class="modal-footer form-prop-modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
	$(".btn-edit[data-target='#myModal']").click(function(event) {
			event.preventDefault();
			populateBSModalTREditor(this);
	});

	$(".btn-plus-form-properties[data-target='#myModal']").click(function(event) {
			event.preventDefault(); 

		var genModalBody = $('<div id="genModalContent"></div>');
		  var genModalForm = $( '<div></div>' ); 
		$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "addRelatedRowsForm", "Forms", $lexicalEntry->part_of_speech, $lexicalEntry->id, $lexicalEntry->canonical_form->id  ]); ?>', function( data ) {
		  genModalForm.html( data ); 
		});
 
		genModalBody.append(genModalForm);
		$('#modal-body-gen').html(genModalBody);
	});
	/**/
	$('.form-prop-modal-footer .btn-save').click(function(e) {
		e.preventDefault();
		var form = $('#formPropModalForm');
		var formData = form.serialize();
		// send form with ajax
		$.ajax({
			type: "POST",
			url: form.attr('action'),
			datatype: 'html',
			data: formData,
			error: function( xhr )
			{
				$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
			},
			success: function( data )
			{
				$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				$('.form-prop-table[data-form-id='+$('#add-form-prop-form-id').val()+']').append(data);
			},
			complete: function()
			{
			   $('#formPropModal').modal('hide');
			}
		});
	});
});
</script>