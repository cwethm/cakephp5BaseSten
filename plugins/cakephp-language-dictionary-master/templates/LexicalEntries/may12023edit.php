<?php
/** *****************************************
/* main template for editing lexical_entries
/* divided into sub-templates in the tabs
/**/
	$newnavlink = "";
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
	$addToUrl = '';
	$urlParams = [];
	$passedData = [];
	$pageData = '';
	if(!empty($finderoptions) ) {
		if(!EMPTY($finderoptions))
		{
			$passedData = $finderoptions;
		} 		 
		$concat = ''; 
		$urlParams['pageParams'] = 1;
		$concat = '&';
		foreach($passedData as $k=>$v) {
			if(strtolower($k) != 'page' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bsort%5D' && strtolower($k) != '_method') {
				if(is_array($v)) {
					/** /
					foreach($v as $k1=>$v1) {
						$urlParams[$k.'.'.$k1] = $v1;
						$addToUrl .= $concat.$k.'['.$k1.']='.$v1; 
						$concat = '&';
					}
					/**/
				} else {
					if(!EMPTY($v))
					{
						$urlParams[$k] = $v;
						$addToUrl .= $concat.$k.'='.$v; 
						$concat = '&';
					}
				}
			}
		}
		if(!EMPTY($passedData['actionname']))
		{
			$pageData .= 'actionname='.$passedData['actionname'];	
		}
		if(!EMPTY($passedData['forms']['page']))
		{
			$pageData .= '&forms%5Bpage%5D='.$passedData['forms']['page'];	
		}
		if(!EMPTY($passedData['forms']['sort']))
		{
			$pageData .= '&forms%5Bsort%5D='.$passedData['forms']['sort'];	
		}
		if(!EMPTY($passedData['forms']['direction']))
		{
			$pageData .= '&forms%5Bdirection%5D='.$passedData['forms']['direction'];	
		}
			$firstConcatChar = substr($addToUrl, 0, 1);  // returns first character for get Data to make sure it's a ?
		/**/
		if($firstConcatChar!='?' && strlen($addToUrl) > 0 )
		{
			if($firstConcatChar=='&')
			{
				$addToUrl = '?'.trim('$addToUrl', '&?');
			}
			else
			{
				$addToUrl = '?'.$addToUrl;
			}
		}
		/**/
	}
?>
<div class='container-fluid'>
	<div class="row">
	  <div class="col-sm-12 col-md-2"><!-- // side nav menu // -->
		<ul id="side-nav-menu" class="nav nav-tabs flex-column">
			<!-- //** /
			<li><?= $this->Form->postLink(__('<-- Back to Dictionary'), ['controller' => 'Dictionaries','action' => 'view', '3', '?'=>$urlParams ], [ 'class' => 'ui-button', 'style' => 'margin-left: 55px;', 'escape'=>false, 'method'=>'post']) ?></li>
			//**/ -->
			<li><?php
				if(EMPTY($finderoptions['closetab']))
				{
					echo $this->Form->postLink(__('<-- Back to Dictionary'), $refererpage.'?'.$pageData, [ 'data'=>$finderoptions, 'class' => 'ui-button', 'style' => 'margin-left: 55px;', 'escape'=>false, 'method'=>'post']); 
				}
				else
				{
					echo $this->Form->button('<-- Close Edit', [
							'type' => 'button',
							'label' => false,
							'class' => 'form-save float-right b-2 p-1 m-1',
							'onclick' => 'window.close();',
					]);
				}
				?></li>
			<li>&nbsp;</li> 
		</ul>
	  </div><!-- // end of side nav menu // -->
	  <div class="tab-content col-sm-12 col-md-10"><!-- // tab content area // -->
		<?php 
		/*** core edit details-pane
		*************************** 
		/*************************/
		?>
		<div class="tab-pane container active col-sm-12" id='edit-details-pane' role='tabpanel'>  
			<div class="row"> 
			  <div class="col-sm-12 col-md-6 p-0">
				<?php // core-entry-details BS card, and cake Form ?>
				<div class="container mt-3 p-0">
					<div class="card bg-info">
						<?php
							echo $this->Form->create($lexicalEntry);
						?>
					  <div class="card-header text-white py-0"><?php
							echo $this->Form->button('save <span class=\'wordsaveddiv\'></span>', [
									'type' => 'button',
									'label' => false,
									'class' => 'form-save float-right b-2 p-1 m-1'
							]);
							?><h5 class="p-2">core entry data</h5>
						</div>
						<div class="card-body p-2"> 
						  <div class="card bg-light p-1">
							<div class="p-3">
							<!-- // use cakephp form helper to create fields --> 
							<?php // use a separate element?
								 
							echo $this->Form->input('name', [
								'prepend' => 'Lemma(*)',
								'label' => false,
							]);
							echo $this->Form->input('translated', [
								'prepend' => 'Translateable As',
								'append' => $this->Form->checkbox('translated_lock'),
								'label' => false,
							]);
							echo $this->Form->input('entry_type', [
								'readonly'=>'readonly',
								'prepend' => 'entry type',
								'label' => false,
								'options' => ['word'=>'word','phrase'=>'phrase','part'=>'part']
							]);
							echo $this->Form->input('part_of_speech', [
								'readonly'=>'readonly',
								'prepend' => 'part of speech',
								'label' => false,
								'options' => $valueSetArray['part_of_speech']
							]);
							/** / echo $this->Form->input('language_id', [
								'prepend' => 'language',
								'label' => false,
								'options' => $languages
							]);
							/**/
							?>
							<div id="dictionariesaccordion">
							  <div class="card">
								<div class="card-header">
								  <span class="mb-0"><a class="card-link collapsed" data-bs-toggle="collapse" href="#collapseDictionariesIds" style="margin:5px auto	;">
									Add Entry To Dictionaries
										<span><?= $this->Html->icon('caret-down') ?></span>
									</a>
								  </span>
								</div>
								<div id="collapseDictionariesIds" class="collapse hide" data-parent="#dictionariesaccordion">
								  <div class="card-body">
									<?php
									echo $this->Form->control('dictionaries._ids', [
										'type' => 'select',
										'options' => $dictionaries,
										'label' => false,
										'class' => 'form-check',
										'multiple' => 'checkbox'
									]);
									?>
								  </div>
								</div>
							  </div>
							</div>
							<?php
							echo $this->Form->input('tags', ['type'=>'text', 'id'=>'entrytags']);
							echo $this->Form->end(); 
								?>
							</div>
								<div class="card bg-secondary border border-warning">
								
								  <div class="card-header bg-dark text-light">linguistic properties</div>
			
								  <div class="card-body p-2"> 
									<!-- // button to add linguistic properties -->
									<!-- // list of linguistic properties -->
									<?php //
										echo $this->element('words/linguistic-details'); 
									?> 
								  </div> 
								</div>
						   </div>
					  </div> 
					</div>
				</div>
				<?php // BS card, and accordion of child forms ?>
				<div class="container mt-3 p-0">
					<div class="card bg-primary"> 
					  <div class="card-header text-white py-0"><h5 class="p-2">entry forms</h5>
						</div>
						<div class="card-body p-2"> 
						  <div class="card bg-light p-1">
							<!-- // use cakephp form helper to create fields --> 
								<?php // use a separate element?
									echo $this->element('entry_form_accordion');
								?>
							</div>
					  </div> 
					</div>
				</div>
			  </div>
			  <div class="col-sm-12 col-md-6 p-0">
				<?php // BS card, and accordion of core-sense-editing ?>
				<div class="container mt-3 p-0">
					<!--// sense form -->
					<?php //
						echo $this->element('words/edit_core_sense'); 
						/** /
						/**/
					?>
				</div> 
			  </div>
			  
			</div>
		</div>
		 <?php
			$newnavlink .= "<li>".$this->Html->link("Lexicon Entry", '#edit-details-pane', ['class'=>'nav-link active', 'data-bs-toggle'=>'tab'])."</li>";  
		 ?> 
		<?php
		/*** media-usage-tab
		*************************** 
		/*************************/
		?>
		<div class='tab-pane container fade col-sm-12' id='sense-media-pane' role='tabpanel'>
			<div class="row"> 
			  <div class="col-sm-12 col-md-6 p-0">
					<?php //
						echo $this->element('words/media-list'); 
						/** /
						/**/
					?>
			  </div>
			  <div class="col-sm-12 col-md-6 p-0">
					<?php //
						echo $this->element('words/edit-cover-media'); 
						echo $this->element('words/usages-list'); 
						/** /
						/**/
					?>
			  </div>
			</div>
		</div>
		<?php
			$newnavlink .= "<li>".$this->Html->link("Usage/Media", '#sense-media-pane', ['class'=>'nav-link', 'data-bs-toggle'=>'tab'])."</li>"; 
		?> 

		<?php
		/*** legacy-data-tab
		*************************** 
		/*************************/
		if(!EMPTY($lexicalEntry->legacy_word))
		{
		?>
		<div class='tab-pane container fade col-sm-12' id='legacy-data-pane' role='tabpanel'>
			<div class="row"> 
			  <div class="col-sm-12 col-md-6 p-0">
				<table>
					<thead>
						<tr>
							<th>field</tn>
							<th>value</tn>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><?= __('Denotes') ?></td>
							<td><?= h($lexicalEntry->legacy_word->denotes) ?></td>
						</tr>
						<tr>
							<td><?= __('Otder Form') ?></td>
							<td><?= h($lexicalEntry->legacy_word->otder_form) ?></td>
						</tr>
						<tr>
							<td><?= __('Category') ?></td>
							<td><?= h($lexicalEntry->legacy_word->category) ?></td>
						</tr>
						<tr>
							<td><?= __('Joe') ?></td>
							<td><?= h($lexicalEntry->legacy_word->joe) ?></td>
						</tr>
						<tr>
							<td><?= __('Old Comments') ?></td>
							<td><?= h($lexicalEntry->legacy_word->old_comments) ?></td>
						</tr>
						<tr>
							<td><?= __('Serial Number') ?></td>
							<td><?= h($lexicalEntry->legacy_word->serial_number) ?></td>
						</tr>
						<tr>
							<td><?= __('Last Date Edit') ?></td>
							<td><?= h($lexicalEntry->legacy_word->last_date_edit) ?></td>
						</tr>
						<tr>
							<td><?= __('Dictionary Level') ?></td>
							<td><?= h($lexicalEntry->legacy_word->dictionary_level) ?></td>
						</tr>
						<tr>
							<td><?= __('Sample Sentence') ?></td>
							<td><?= h($lexicalEntry->legacy_word->sample_sentence) ?></td>
						</tr>
						<tr>
							<td><?= __('Subject 1') ?></td>
							<td><?= h($lexicalEntry->legacy_word->subject_1) ?></td>
						</tr> 
					</tbody>
				</table>
			  </div> 
			</div>
		</div>
		<?php
			$newnavlink .= "<li>".$this->Html->link("Legacy Data", '#legacy-data-pane', ['class'=>'nav-link', 'data-bs-toggle'=>'tab'])."</li>"; 
		}
		?> 
		<div class="tab-pane container fade col-sm-12" id='comments-pane' role='tabpanel'>  
			<div class="row"> 
			  <div class="col-sm-12 col-md-6">

			   <?php echo $this->element('Comments/comments'); ?> 
   			   <?php 
					$item = $lexicalEntry;
					echo $this->Comment->form($item); 
				?>    
			  </div>
			  <div class="col-sm-12 col-md-6">
					<?php //
						//  
						/** /
						/**/
					?>
			  </div>
			</div>
		</div>
		<?php
			$newnavlink .= "<li>".$this->Html->link("Comments", '#comments-pane', ['class'=>'nav-link', 'data-bs-toggle'=>'tab'])."</li>"; 
		?> 
	  </div><!-- // end of tab content area // -->
	</div><!-- // end of main container-fluid row // -->
</div><!-- // end of main container-fluid div // -->

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
                 <h4 class="modal-title text-start" id="myModalLabel">Modal title</h4>
                 <button type="button" class="btn-close float-end bg-danger" data-bs-dismiss="modal"></button>

            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
function saveTags(tagInputId) 
{
	/* */
	var form = $(tagInputId).closest("form");
	var formData = form.serialize();
	// send form with ajax
	$.ajax({
		type: "POST",
		url: form.attr('action'),
		datatype: 'json',
		data: formData,
		error: function( xhr )
		{
		   $('.wordsaveddiv').show();
			$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
		},
		success: function( data )
		{
		   $('.wordsaveddiv').show();
			$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
		},
		complete: function()
		{
		   $('.wordsaveddiv').hide(8900);
		}
	});				
}
	$(document).ready(function(e) {
		/** /
		 $("#entrytags").tagit({
			 allowSpaces: true,
			 placeholderText: 'add tag',
			afterTagAdded: function(event, ui) {
					/* save Function or form submit */
					// $("#wordeditformid").submit();
					/** /
				if(ui.duringInitialization !== true)
				{
					saveTags("#entrytags");
				}
			},
			afterTagRemoved : function(event, ui) {
					/* save Function or form submit */
					// $("#wordeditformid").submit();
					/** / 
				saveTags("#entrytags");
			}
		});
		var oDropdown = $("#choosecoverimg").msDropdown().data("dd");
		oDropdown.refresh(); //or
		/**/    

		$('#choosecoverimg').selectpicker();
		$('#choosecoversound').selectpicker();

		// ajax submit main form
		$("#choosecoverimg").change(function(e){
			e.preventDefault();
			var form = $('#editcovermediacard');
			var formData = form.serialize();
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action'),
				datatype: 'json',
				data: formData,
				beforeSend: function(xhr) {
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				},
				complete: function()
				{
					$("#loading").hide(200);  
				   $('.wordsaveddiv').hide(8900);
				}
			});
		});
		$("#choosecoversound").change(function(e){
			e.preventDefault();
			var form = $('#editcovermediacard');
			var formData = form.serialize();
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action'),
				datatype: 'json',
				data: formData,
				beforeSend: function(xhr) {
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				},
				complete: function()
				{
					$("#loading").hide(200);  
				   $('.wordsaveddiv').hide(8900);
				}
			});
		});
	$(".btn-plus-linguistic-description[data-bs-target='#myLdModal']").click(function(event) {
			event.preventDefault(); 
		var thisbtn = $(this);
		var modalBody = $('<div id="modalContent"></div>');
			$('#linguisticdescriptions-form-id').val(thisbtn.data('form-id'));
			$('#linguisticdescriptions-form-id').find('option').show();
			$('#linguisticdescriptions-lemon-attribute-id').find('option.hide'+thisbtn.data('form-id')).hide();
		  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/linguistic-descriptions/add" method="post" data-updateaction="addnew" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');
		  var num = $('.linguistic-descriptions-input').closest('div.searchBlock select').prop("id");
		$('.linguistic-descriptions-input').closest('div.searchBlock').clone(true,true).prop('id', 'formaccordionprops'+num ).appendTo(modalForm);
 
		modalBody.append(modalForm);
		$('.modal-body').html(modalBody);
	});
	$(".btn-plus-form[data-bs-target='#myModal']").click(function(event) {
			event.preventDefault(); 
		var thisbtn = $(this);
		var modalTitle = 'Add New Lexical Form';
		var modalBody = $('<div id="modalContent"></div>');
		  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/forms/add" method="post" data-updateaction="addnew" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');
		  var num = $('.forms-input').closest('div.searchBlock select').prop("id");
		$('.forms-input').closest('div.searchBlock').clone(true,true).prop('id', 'modal'+num ).appendTo(modalForm);
 
		modalBody.append(modalForm);
		$('#myModalLabel').html(modalTitle);
		$('.modal-body').html(modalBody);
	});
		/** / trying generic bs edit /**/
		$(".btn-edit[data-bs-target='#myModal']").click(function(e) {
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
					var inputfield = "<select class='form-control "+$(thisrow).data('item-id')+""+columnFieldNames[i].replace(/([^a-z0-9]+)/gi, '-')+"' name='"+columnFieldNames[i]+"' /></select>";
					formGroup.append(inputfield);
					$('.'+$(thisrow).data('item-id')+columnFieldNames[i]).empty();
					$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>/'+columnFieldPairMaster[i]+'/'+columnValues[i]+'/'+<?php echo !EMPTY($lexicalEntry->canonical_form->id); ?>+'/'+<?php echo !EMPTY($lexicalEntry->translateable_as_form->id); ?>, function( data ) {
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
		
  $("#myModal").on('hidden.bs.modal', function(){
		  $('.modal-body').html('');
  });
  
		$(".btn-ld-delete[data-bs-target='delete']").click(function(event) {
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
		$(".btn[data-bs-target='delete']").on('click', function(event) {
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
		$('#myModal .modal-footer .btn-save').click(function(e) {
			e.preventDefault();
			var form = $('#myModal').find("form");
			if(form.data('appendtable')!==null)
			{
			    var appendtable = form.data('appendtable');
			}
			else
			{
			    var appendtable = 'medialisttable';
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
				   $('#myModal').modal('hide');
				}
			});
		});
		$('.form-save').click(function(e) {
			e.preventDefault();
			var form = $(this).closest("form");
			var formData = form.serialize();
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action'),
				datatype: 'json',
				data: formData,
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded'); 
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				},
				complete: function()
				{
				$("#loading").hide(200);  
				   $('.wordsaveddiv').hide(8900);
				}
			});				
		});
		$('#myModal').on('hidden.bs.modal', function () {
			// do something…
			$('.pairedselectslave').empty();
		});  
		
			 
		 $("#entrytags").   tagit({
			 allowSpaces: true,
			 placeholderText: 'add tag',
			afterTagAdded: function(event, ui) {
					/* save Function or form submit */
					// $("#wordeditformid").submit();
					/**/
				if(ui.duringInitialization !== true)
				{
					//saveTags("#entrytags");
				}
			},
			afterTagRemoved : function(event, ui) {
					/* save Function or form submit */
					// $("#wordeditformid").submit();
					/**/
				//saveTags("#entrytags");
			}
		});
	});
	$("ul#side-nav-menu").append('<?= $newnavlink ?>');
</script>

<div style="display:none;">
<?php echo $this->Search->addForm('LinguisticDescriptions', ['legend'=>false]);?>
</div>
