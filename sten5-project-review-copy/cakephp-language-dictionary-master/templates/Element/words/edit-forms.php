<?php
/*
	this is the list of Stories
*/
?>
<div class="row">
    <div class="card col-12">
        <div class="card-header row bg-secondary text-light">
            <h5 class="col-8 align-middle h-100">
                Other Forms 
            </h5>
            <div class="col-4">
                <button 
                    class="btn btn-success btn-add-new-form float-end"
                    data-bs-target='#myFormsModal' 
                    data-table-name='LanguageDictionary/forms' 
                    data-item-id='<?= $lexicalEntry->id ?>' 
                    data-appendtable='.form-append-accordion' 
                    data-bs-toggle='modal'
                    data-bs-field-word='<?= $lexicalEntry->name ?>'
                    data-updateaction='addnew'
                 >
                    <i class="fa fa-plus"></i>
                    new form
                </button>
            </div> 
        </div>
        <div class="card-body row">
            <div class="col-12 m-0 p-0">
                <div class="form-accordion form-append-accordion">
                <?php
                    foreach($lexicalEntry->lemon_forms as $thisform):
                ?>
                    <div class="card accordion row">
                      <div class="card-header accordion-header col-12  m-0 p-0">
                            <a class="btn accordion-button p-0 m-0" data-bs-toggle="collapse" href="#shelf-form-form_type-<?= $thisform->id; ?>"> 
                                <h5 class="m-1">
                                    <span class="badge bg-primary m-1"><?= $thisform->language->name; ?></span> 
                                    <?= $thisform->form_type; ?> Form = <?= $thisform->written_representation; ?>
                                </h5>
                            </a>
                      </div>
                      <div id="shelf-form-form_type-<?= $thisform->id; ?>" class="collapse" data-bs-parent="#form-accordion">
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
			                        <td class="bseditable d-none" data-bs-field-name="id" data-bs-field-type="hidden" data-bs-value="<?php echo $thisform->id; ?>">&nbsp;</td> 
			                        <td class="col-4" data-field-bs-type="readonly" data-bs-field-name="written_representation">written_representation</td> 
			                        <td class="bseditable col-7" data-field-bs-type="readonly" data-bs-field-name="written_representation"><?= $thisform->written_representation; ?></td> 
		                        </tr>
		                        <tr>
			                        <td class="bseditable d-none" data-bs-field-name="id" data-bs-field-type="hidden" data-bs-value="<?php echo $thisform->id; ?>">&nbsp;</td> 
			                        <td class="col-4" data-field-bs-type="readonly" data-bs-field-name="form_type">form_type</td> 
			                        <td class="bseditable col-7" data-field-bs-type="readonly" data-bs-field-name="form_type"><?= $thisform->form_type; ?></td> 
		                        </tr>
		                        <tr>
			                        <td class="bseditable d-none" data-bs-field-name="id" data-bs-field-type="hidden" data-bs-value="<?php echo $thisform->id; ?>">&nbsp;</td> 
			                        <td class="col-4" data-field-bs-type="readonly" data-bs-field-name="language_id">language</td> 
			                        <td class="bseditable col-7" data-field-bs-type="readonly" data-bs-field-name="language_id" data-bs-value="<?php echo $thisform->language_id; ?>"><?= $thisform->language->name; ?></td> 
		                        </tr>
	                        </tbody>
                        </table>

<table class="table table-striped table-bordered table-condensed table-hover table-sm table-linguistic-description-table" id="linguistic-forms-descriptions-edit-table-<?= $thisform->id; ?>" data-bs-modal-target="#myLdModal">
	  <thead>
		<tr class="table-success"">
		    <th colspan="4">LinguisticDescriptions of form                
		        <button 
                    class="btn btn-success btn-plus-linguistic-description float-end"
                    data-bs-target='#myLdModal'
                    data-table-name='LanguageDictionary/linguistic-descriptions' 
                    data-item-id='<?= $thisform->id; ?>' 
                    data-appendtable='linguistic-forms-descriptions-edit-table-<?= $thisform->id; ?>' 
                    data-bs-toggle='modal'
                    data-updateaction='addnew'
                    data-lexical-entry-id='<?= $lexicalEntry->id; ?>'
                    data-form-id='<?=  $thisform->id; ?>'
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
		    if(!EMPTY($thisform->linguistic_descriptions))
		    {
					$hideoption = "";
		        foreach($thisform->linguistic_descriptions as $fromprop):
		        
		?>

		<?php 
			$hideoption .= "$('#linguisticdescriptions-lemon-attribute-id').find('option[value=".$fromprop->lemon_attribute_id."]').addClass('hide".$lexicalEntry->canonical_form->id."');";
		?>
			<tr class="" data-item-id="<?php echo $fromprop->id; ?>"> 
                <td style="" class="bseditable d-none" data-item-id="<?php echo $fromprop->id; ?>"><?php echo $fromprop->id; ?></td>
	                <td class="bseditable col-4" data-item-id="<?php echo $fromprop->id; ?>" data-field-val="<?php echo $fromprop->lemon_attribute_id; ?>"><?= h($fromprop->lemon_attribute->name) ?></td> 
                <td class="bseditable col-7" data-valueseturl='<?= $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>' data-item-id="<?php echo $fromprop->id; ?>" data-field-pair-master="<?php echo $fromprop->lemon_attribute_id; ?>" data-canonical-iten-id="<?= $lexicalEntry->canonical_form->id; ?>" data-translated-iten-id="<?= $lexicalEntry->translateable_as_form->id; ?>" ><?= h($fromprop->value) ?></td>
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
                
				<?php endforeach; ?>
                </div>
            </div>
        </div> 
        <div class="card-footer row bg-secondary shadow mb-3">
            <div class="col-12">
                <!-- // place for footer buttons or info or whatever-->
            </div> 
        </div>
    </div>
</div>
<!-- The Modal -- s>
<div class="modal fade" id="myFormsModal" tabindex="-1" role="dialog" aria-labelledby="myFormsModalLabel"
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
                 <h4 class="modal-title text-start" id="myFormsModalLabel">Modal title</h4>
                 <button type="button" class="btn-close float-end bg-danger" data-bs-dismiss="modal"></button>

            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-form-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<!-- The Modal -->
<div class="modal fade" id="myFormsModal" tabindex="-1" role="dialog" aria-labelledby="myLdModalLabel"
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
            <div class="modal-body form-modal-body">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-forms-save">Save changes</button>
            </div>
        </div>
    </div>
</div> <!-- >// -->
<script>
$(document).ready(function(e) {
    /** /
    /* save new ld to a form
    /**/
    $('#myFormsModal .modal-footer .btn-forms-save').click(function(e) {
			e.preventDefault();
			var form = $('#myFormsModal').find("form");
			if(form.data('appendtable')!==null)
			{
			    var appendtable = form.data('appendtable');
			}
			else
			{
			    var appendtable = '.linguistic-forms-table';
			}
			var tritemid = form.data('item-id');
			var updateaction = form.data('updateaction');
			var formData = form.serialize();
				
			var appendselector = appendtable;
			
			if(appendtable.charAt(0)!='.')
			{
				var appendselector = '#'+appendtable;
			}
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action')+'/'+tritemid+'/'+appendtable,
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
				   $('#myFormsModal').modal('hide');
				}
			});
		});
    /** /
    * add linguisticDescription to canonical
    /** /
    /**/
	$(".btn-add-new-form[data-bs-target='#myFormsModal']").click(function(event) {
			event.preventDefault(); 
		var thisbtn = $(this);
		var modalBody = $('<div id="modalFormContent"></div>');
			$('#forms-lexical-entry-id').val(thisbtn.data('item-id'));
			$('#forms-form_type').find('option').show();
			$('#forms-form_type').find('option.hide'+thisbtn.data('form-type')).hide();
		  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/forms/add/<?php echo $lexicalEntry->id; ?>" method="post" data-updateaction="addnew" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');
		  var num = $('.forms-input').closest('div.searchBlock select').prop("id");
		$('.forms-input').closest('div.searchBlock').clone(true,true).prop('id', 'formaccordionprops'+num ).appendTo(modalForm);
 
		modalBody.append(modalForm);
		$('.modal-body').html(modalBody);
	});
	var myFormsModalEl = document.getElementById('myFormsModal')
    myFormsModalEl.addEventListener('hidden.bs.modal', function (event) {
      // do something...
		$('.modal-body').html('');
    })

    /** /
    /* save new ld to a form
    /**/
    $('#myFormsModal .modal-footer .btn-form-save').click(function(e) {
			e.preventDefault();
			var form = $('#myFormsModal').find("form");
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
				   $('#myFormsModal').modal('hide');
				}
			});
		});
});
</script>
