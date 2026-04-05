<?php
	if(!EMPTY($lexicalEntry->canonical_form))
	{ 
			?>	
			<!-- // <h3>Canonical Form</h3> -->
<div class="bg-light p-1">
 <div style="float:left;"><?php
	echo $this->Form->button('i:plus add lexical property', ['class'=>'btn btn-success btn-plus-linguistic-description', 'data-bs-target'=>'#myLdModal', 'data-table-name'=>'LanguageDictionary/linguistic-descriptions' ,	'data-bs-toggle'=>'modal', 'data-lexical-entry-id'=>$lexicalEntry->id,  'data-bs-field-word'=>$lexicalEntry->name, 'data-appendtable'=>'canonical-linguistic-description-table', 'data-form-id'=>$lexicalEntry->canonical_form->id]);
?></div><div style="margin-left:200px;" class="wordsaveddiv">&nbsp;</div>

   <div class="container-fluid m-0 p-0">
	
			<table class="table table-striped table-bordered table-condensed table-hover table-sm table-linguistic-description-table" id="canonical-linguistic-description-table" data-modal-target="#myLdModal">
			  <thead>
				<tr class="d-flex"> 
					<th class="bseditable d-none" data-field-name="LinguisticDescriptions[id]" data-field-type="hidden">&nbsp;</th> 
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
				<tbody>
				<?php 
					$hideoption = "";
					foreach ($lexicalEntry->canonical_form->linguistic_descriptions as $prop): ?>
				<?php 
					$hideoption .= "$('#linguisticdescriptions-lemon-attribute-id').find('option[value=".$prop->lemon_attribute_id."]').addClass('hide".$lexicalEntry->canonical_form->id."');";
				?>
				<tr class="d-flex" data-item-id="<?php echo $prop->id; ?>"> 
					<td style="" class="bseditable d-none" data-item-id="<?php echo $prop->id; ?>"><?php echo $prop->id; ?></td>
						<td class="bseditable col-4" data-item-id="<?php echo $prop->id; ?>" data-field-val="<?php echo $prop->lemon_attribute_id; ?>"><?= h($prop->lemon_attribute->name) ?></td> 
					<td class="bseditable col-7" data-valueseturl='<?= $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>' data-item-id="<?php echo $prop->id; ?>" data-field-pair-master="<?php echo $prop->lemon_attribute_id; ?>" data-canonical-iten-id="<?= $lexicalEntry->canonical_form->id ?>" data-translated-iten-id="<?= $lexicalEntry->translateable_as_form->id ?>" ><?= h($prop->value) ?></td>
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
										// echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $prop->id], ['confirm' => __('Are you sure you want to delete # {0}?', $prop->id),  'class'=>'btn', 'data-bs-target'=>'delete', 'data-item-id'=>$prop->id, 'data-table-name'=>'LanguageDictionary/linguistic-descriptions']); 
										echo $this->Html->link(__('Delete'), [ 'controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $prop->id], [ 'class'=>'btn-ld-delete dropdown-item', 'data-bs-target'=>'delete', 'data-item-id'=>$prop->id, 'data-form-id'=>$prop->form_id, 'data-attribute-id'=>$prop->lemon_attribute_id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']); 
									?> 
									<?= $this->Form->button('i:pen', ['class'=>'btn btn-primary btn-ld-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myLdModal', 'data-item-id'=>$prop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$prop->id, 'data-appendtable'=>'.table-linguistic-description-table', 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$prop->id.']', 'data-updateaction'=>'update', 'data-lemon-id'=>$prop->lemon_attribute_id, 'data-form-id'=>$prop->form_id, 'data-valueseturl'=> $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ])]) ?>
								</div>
							</div>
						</td>
						<?php
						}
					?> 
				 </tr>
				</tbody>
				<?php endforeach; ?>
			</table>
			<?php 
	}
?>
<!-- The Modal -->
<div class="modal fade" id="myLdModal" tabindex="-1" role="dialog" aria-labelledby="myLdModalLabel"
aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-light col">  
                 <h4 class="modal-title text-start" id="myLdModalLabel">Modal title</h4>
                 <button type="button" class="btn-close float-end bg-danger" data-bs-dismiss="modal"></button>

            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-ld-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(e) {
    /** /
    /* save new ld to a form
    /**/
    $('#myLdModal .modal-footer .btn-ld-save').click(function(e) {
			e.preventDefault();
			var form = $('#myLdModal').find("form");
			if(form.data('appendtable')!==null)
			{
			    var appendtable = form.data('appendtable');
			}
			else
			{
			    var appendtable = 'canonical-linguistic-description-table';
			}
			var tritemid = form.data('item-id');
			var updateaction = form.data('updateaction');
			var lemonAttributeId = form.data('lemon-id');
			var formId = form.data('form-id');
			var formData = form.serialize();
				
			var appendselector = appendtable;
			
			if(appendtable.charAt(0)!='.')
			{
				var appendselector = '#'+appendtable;
			}
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action')+'/'+appendtable,
				datatype: 'html',
				data: formData,
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
					//$('#pagination-container').hide(53);
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
					if(updateaction=='addnew')
					{
						$(appendselector).append(data);
						if(lemonAttributeId)
						{
							$(":input[name='LinguisticDescriptions[lemon_attribute_id]'] option[value='"+lemonAttributeId+"']").addClass('hide'+formId);
						}
					}
					if(updateaction=='update')
					{
						$(appendselector).find('tr[data-item-id='+tritemid+']').replaceWith(data);
					}
					$("#loading").hide(200);  
				},
				complete: function( xhr )
				{
					console.log( xhr );
				   $('#myLdModal').modal('hide');
				}
			});
		});
	
    /** /
    * add linguisticDescription to canonical
    /**/
	var myLdModalEl = document.getElementById('myLdModal')
    myLdModalEl.addEventListener('hidden.bs.modal', function (event) {
      // do something...
		$('#myLdModal .modal-body').html('');
    })
    myLdModalEl.addEventListener('show.bs.modal', function (event) {
      // do something...
	  // Button that triggered the modal
	  var thisbutton = event.relatedTarget;
	  // tr of data-table  
	  // Extract info from data-bs-* attributes
	  //var recipient = thisbutton.getAttribute('data-bs-field-stuff');
	  var recipient = $(thisbutton).data('bs-field-word');
	  // If necessary, you could initiate an AJAX request here
	  // and then do the updating in a callback.
	  //
	  // Update the modal's content.
	  var modalTitle = myLdModalEl.querySelector('.modal-title')
	 // var modalBodyInput = exampleModal.querySelector('.modal-body input')

	  modalTitle.textContent = 'New linguistic description for ' + recipient
	 // modalBodyInput.value = recipient
    })
});
</script>
        </div>
