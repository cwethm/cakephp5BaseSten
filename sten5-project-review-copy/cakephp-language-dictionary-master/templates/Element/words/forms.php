<div class="row">
<div class="col col-xs-6 col-lg-4"><?php
	echo $this->Form->button('i:plus add new form', ['class'=>'btn btn-success btn-plus btn-plus-form',     ]);
?>
</div>
<div class="col col-xs-6 col-lg-8">
	<div class="wordsaveddiv">&nbsp;</div>
</div>
</div>  
<div id="form-container">
	<?php
	if(!EMPTY($lexicalEntry->forms) && count($lexicalEntry->forms)>1)
	{ ?>
		<div class="accordion" id="accordionForms">
		<?php
		foreach($lexicalEntry->forms as $form)
		{
			if($form->form_type != 'canonical')
			{
				?>	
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
							echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus-form-properties', 'data-target'=>'#myModal', 'data-item-id'=> $form->id, 'data-form-id'=> $form->id, 'data-toggle'=>'modal', 'data-appendtable'=>'.form-prop-table[data-form-id=\''.$form->id.'\']']);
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
			<?php
			}
		}?>
		</div>
		<?php
	}  ?>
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
            <div class="form-prop -modal-body"></div>
            <div class="modal-footer form-prop-modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {

	$('#accordionForms').collapse({
	  toggle: false
	});
	$(".btn-edit[data-target='#myModal']").click(function(event) {
			event.preventDefault();
			populateBSModalTREditor(this);
	});

	$(".btn-plus-form-properties[data-target='#myModal']").click(function(event) {
			event.preventDefault(); 
		var thisform = $(this).data('form-id');
		var genModalBody = $('<div id="genModalContent"></div>');
		  var genModalForm = $( '<div></div>' ); 
		$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "addRelatedRowsForm", "Forms", $lexicalEntry->part_of_speech, $lexicalEntry->id, $thisform  ]); ?>', function( data ) {
		  genModalForm.html( data ); 
		});
 
		genModalBody.append(genModalForm);
		$('#modal-body-gen').html(genModalBody);
		
		var genModalFooter = $('<div id="genModalFooterContent"></div>');
		footerbuttons = '<button type="button" class="btn btn-default" data-dismiss="modal">Close</button><button type="button" class="btn btn-primary btn-save-form-properties">Save changes</button>';
		genModalFooter.append(footerbuttons);
		$('#modal-body-footer').html(genModalFooter);
	});
	/**/
	$('.btn-save-form-properties').click(function(e) {
		e.preventDefault();
		var form = $('#formPropModal').find("form");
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
	$(".btn-plus-form[data-target='#myModal']").click(function(event) {
			event.preventDefault(); 

		var genModalBody = $('<div id="genModalContent"></div>');
		  var genModalForm = $( '<div></div>' ); 
		$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "addRelatedFormsRowsForm", "Forms", $lexicalEntry->part_of_speech, $lexicalEntry->id, $lexicalEntry->canonical_form->id  ]); ?>', function( data ) {
		  genModalForm.html( data ); 
		});
 
		genModalBody.append(genModalForm);
		$('#modal-body-gen').html(genModalBody); 
		
		var genModalFooter = $('<div id="genModalFooterContent"></div>');
		footerbuttons = '<button type="button" class="btn btn-default" data-dismiss="modal">Close</button><button type="button" class="btn btn-primary btn-save-forms">Save changes</button>';
		genModalFooter.append(footerbuttons);
		$('#modal-body-footer').html(genModalFooter);
	});
	/**/
	$('.btn-save-form-properties').click(function(e) {
		e.preventDefault();
		var form = $('#formPropModal').find("form");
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
	/**/
	$('.btn-save-forms').click(function(e) {
		e.preventDefault();
		var form = $(this).closest("form");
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
				$('#accordionForms').append(data);
			},
			complete: function()
			{
			   $('#formPropModal').modal('hide');
			}
		});
	});
});
</script>
