<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $lexicalEntries
 */
		$this->Paginator->options([
			'model' => 'LexicalEntries'
		]);
	  // Change a template
	  $this->Paginator->setTemplates([
	      'first' => '<li class="page-item first"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
	      'prevActive' => '<li class="page-item prev"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
	      'prevDisabled' => '',
	      'nextDisabled' => '',
	      'number' => '<li class="page-item"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
	      'current' => '<li class="page-item active"><em><a class="page-link active" href="">{{text}}</a></em></li>',
	      'nextActive' => '<li class="page-item next"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
	      'last' => '<li class="page-item last"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
	  ]);
	// removed pagination section to be in its own block
?>
<div class='row'>
	<div class="lexicalEntries index col-lg-9 col-md-8 col content">
		<h3><?= h('Lexical Entries') ?></h3>
		
		<?php
			echo $this->element('LanguageDictionary.search_forms/advanced_search_compact_secw');
		?>
		<div class="m-0 p-o" id="pagination-container">
			<?php 
			   //echo $this->Element('min_entries_list'); 
			   echo $this->Element('data_table_general', ['finderoptions'=>$finderoptions]); 
			?>
		</div>
	</div>
	
	<nav class="col-lg-3 col-md-4 col" id="actions-sidebar">
				<?php 	 
					echo $this->Card->startGroup([]);

					if($this->UserAuth->HP( 'LexicalEntriesWordLists', 'addEntriesTo', 'LanguageDictionary') || $this->UserAuth->HP( 'DictionariesLexicalEntries', 'ajax-delete-all', 'LanguageDictionary'))
					{
						echo $this->Card->create([ 'id'=>'select-multiple-records', 'data-multi-select-enabled'=>0, 'collapsible'=>true]);
						echo $this->Card->header('multiple select', []); 
						echo $this->Card->body(); 
						echo "<div id='multiple-select-action-list'>";
						echo "delete-all, and add-to-dictionary, and restore-all";
						if($this->UserAuth->HP( 'DictionariesLexicalEntries', 'ajax-delete-all', 'LanguageDictionary')) 
						{
							echo "<div id='multiple-delete-action-form' class='multi-action ui-state-default'>";
								echo $this->Form->create(NULL, ['id'=>'delete-all-multi-form','url' => ['action' => 'ajax-delete-all']]);
								echo $this->Form->control('ids', ['type'=>'hidden', 'class'=>'idsinputfield', 'id'=>'delete-all-ids']);
								echo $this->Form->button($this->Html->icon('trash').' delete all', ['type' => 'submit','id'=>'ajax-delete-all-action']);
								echo $this->Form->end();
								//echo $this->Form->postLink(__('Delete All'), ['controller' => 'LexicalEntries', 'action' => 'ajax-delete-all' ], ['id'=>'ajax-delete-all-action', 'class'=>'btn', 'target'=>'_blank', 'data-target'=>'delete-all', 'data-table-name'=>'language-dictionary/lexical-entries' ]);
							echo "</div>"; 
						}		
						if($this->UserAuth->HP( 'LexicalEntriesWordLists', 'addEntriesTo', 'LanguageDictionary')) 
						{
							echo "<div id='multiple-add-to-list-action-form' class='multi-action ui-state-default p-3'>";
								echo $this->Form->create(NULL, ['url'=>['controller'=>'LexicalEntriesWordLists','action'=>'addEntriesTo'],'id'=>'add-multi-to-list-form', 'class'=>'ajaxsubmitform', 'data-save-div'=>'.new-entry-saved','data-add-table'=>'#']);
								echo $this->Form->button($this->Html->icon('plus').' add to list', ['type' => 'submit']);
										echo $this->Form->control('word_list_id', [
													'label' => false,
													'options' => $wordListsList, 
													'id'=>'add-to-wordlists-wordlistsids', 
													'empty'=>'(choose one)'
												]);
										/**
										/* look into making lexicalEntries field autofill that pops up suggestions
										/* as characters are entereds
										/**/
										echo $this->Form->control('WordLists.lexical_entries._ids', ['type'=>'hidden', 'class'=>'idsinputfield', 'id'=>'add-to-wordlists-lexcalentryids' ]); 
								
								echo $this->Form->end();
								echo "<div class='new-entry-saved'></div>";
							echo "</div>";
						}
						
						echo "</div>";
						echo "<div  class='idsLog'>";
						echo "</div>";
					echo $this->Card->end();
					}
						$cell = $this->Element('LanguageDictionary.filter_alert_card', $filterParams);
						echo $cell;
						
					if($this->UserAuth->HP( 'WordLists', 'index', 'LanguageDictionary'))
					{
						echo $this->Card->create(['collapsible'=>true]);
						echo $this->Card->header('Word Lists' ); 
						echo $this->Card->body(); 
						if($this->UserAuth->HP( 'WordLists', 'add', 'LanguageDictionary')) 
						{
							echo "<div class='ui-state-default' style='padding:7px;'>".$this->Html->link(__('new word list'), ['controller' => 'WordLists', 'action' => 'add'], ['class'=>'modalformpopper', 'data-toggle'=>'modal', 'data-target'=>'#wordlistsformmodal', 'data-title'=>'add new word list'])."</div>"; 
						}
						echo "<div id='lexical-entry-index-word-lists-list'>";
						echo "<div class='word-lists-side-save'></div>";
							echo $this->Element('entry_index_word_lists');
						echo "</div>";
						echo $this->Card->end();
					}
					
					if($this->UserAuth->HP( 'LexicalEntries', 'add', 'LanguageDictionary')) 
					{
						echo $this->Card->create(['collapsible'=>false] );
						echo $this->Card->header('entries admin'); 
						/**/
						echo $this->Card->body(); 
						echo "<div class='ui-state-default' style='padding:7px;'>".$this->Html->link(__('New Lexical Entry'), ['controller' => 'LexicalEntries', 'action' => 'add'], ['class'=>'modalformpopper', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#entryformmodal', 'data-title'=>'new lexical entry'])."</div>";
						echo "<div class='new-entry-saved'></div>";
						/**/
						// echo "<div class='ui-state-default' style='padding:7px;'>".$this->Html->link(__('Soft Deleted Entries'), ['controller' => 'LexicalEntries', 'action' => 'trashed'], ['class'=>'btn-link', 'data-title'=>'deleted lexical entries'])."</div>";
						echo "<div class='new-entry-saved'></div>";
						/**/
						echo $this->Card->end();
					}
/*					echo $this->Card->create(['collapsible'=>false] );
											echo $this->Card->header('wordLists array_dump'); 
											/** /
											echo $this->Card->body(); 
											echo "<div class='collection-array-dump'>";
											echo pr($wordLists);
											echo "</div>";
											/** /
											echo $this->Card->end();
*/
					echo $this->Card->endGroup();
				?> 	
	</nav>
	    <?php
		    $badgerparams="";
		    $formfill = ""; 
		    foreach($filterParams as $thiskey=>$thisval)
		    {
			    if(!is_array($thisval))
			    {
				    if($thiskey != 'language_id' && $thiskey != 'filters')
				    {
					    $badgerparams .= $this->Html->alert($thiskey.'='.$thisval, [ 'type'=>'info', 'id'=>$thiskey.'-filters', 'class'=>'searchfilteralerts', 'data-filter-key'=>$thiskey ]);
					    $formfill .= "$('#qsearchform').find('.form-control:input[name=".$thiskey."]').val(".$thisval.");\n";
				    }
			    }
			    elseif(count($thisval)>0)
			    {
				    $badgerparams .= $this->Card->create(['class'=>'p-0']);
				    $badgerparams .= $this->Card->header($thiskey); 
				    $badgerparams .= $this->Card->body(['class'=>'p-1 m-0']); 
				    foreach($thisval as $k=>$v)
				    {
					    if(is_array($v))
					    {
						    foreach($v as $k1=>$v1)
						    {
							    $badgerparams .= $this->Html->alert( $v1, [ 'type'=>'info', 'id'=>$k1.'-filters', 'class'=>'searchfilteralerts p-1 m-0', 'data-filter-key'=>$thiskey.'['.$k.'][]', 'data-filter-id'=>$v1 ]);
					    $formfill .= "$('#qsearchform').find('.form-control:input[name=".$k1."]').val(".$v1.");\n";
						    }  
					    }
					    else
					    {
						    $badgerparams .= $this->Html->alert( $v, [ 'type'=>'info', 'id'=>$k.'-filters', 'class'=>'searchfilteralerts p-1 m-0', 'data-filter-key'=>$thiskey, 'data-filter-id'=>$v ]);
					    $formfill .= "$('#qsearchform').find('.form-control:input[name=".$k."]').val(".$v.");\n";
					    }
				    }
				    $badgerparams .= $this->Card->end();
			    }		
		    }
	    ?>
<script>
    $(document).ready(function() {
    <?php // echo $formfill; ?>
	    $('#search-filter-param-list').html('<?= $badgerparams ?>');
	    
	    $('.searchfilteralerts').find('button.close').one('click', function(event){
		    event.preventDefault();
		    var thisfilterkey = $(this).closest('div.searchfilteralerts');
		    var closeField = $('#qsearchform').find('.form-control:input[name="'+thisfilterkey.data('filter-key')+'"]');
		    var closeKey = $(thisfilterkey).data('filter-id');
		    if( $('.form-control:input[name="'+thisfilterkey.data('filter-key')+'"] + div:first').hasClass('radio'))
		    {
			    var firstchecked = $('.form-control:input[name="'+thisfilterkey.data('filter-key')+'"] + div:first').find(':input'); 
			    console.log(firstchecked);
			    firstchecked.trigger('click');
		    }
		    else if($('.form-control:input[name="'+thisfilterkey.data('filter-key')+'"]').closest('div').hasClass('checkbox'))
		    {
			    closeField.prop('checked', false);
		    }
		    else if($('.form-control:input[name="'+thisfilterkey.data('filter-key')+'"]').closest('div').hasClass('select'))
		    {
			    closeField.find("option[value="+closeKey+"]").prop('selected', false);
			    //closeField.val('');
		    }
		    else
		    {
			    closeField.val('');
		    }	
		    $('#qsearchform').submit();
	    });
	    $("#select-multiple-records .card-header h5 a").click(function(event){
		    event.preventDefault();
		    if($('#select-multiple-records').data('multi-select-enabled')==0)
		    {
			    $('#select-multiple-records').data('multi-select-enabled',1);
			    $('.multicb').show(13); 
			    $('.selectAllcb').show(13); 
		    }
		    else
		    {
			    $('#select-multiple-records').data('multi-select-enabled',0)
			    $('.multicb').hide(13); 
			    $('.selectAllcb').hide(13); 
			    $(".multicb").prop("checked", false);
			    $(".selectAllcb").prop("checked", false);
			    $('.idsLog').html('');
			    $('.multi-action').hide();
			    $('.multi-trashed-action').hide();
		    }
	    });
    });
</script>
</div>
<div class="modal fade modaladdrow" id="entryformmodal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Lexical Entry</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <?php
		$this->Form->setConfig('columns', [
			'sm' => [
				'label' => 4,
				'input' => 6,
				'error' => 2
			],
			'md' => [
				'label' => 3,
				'input' => 7,
				'error' => 2
			]
		]);
	   ?>
		<?= $this->Form->create($entryEnt, ['horizontal'=>true,'url'=>['controller'=>'LexicalEntries','action'=>'add'],'id'=>'newentryform', 'class'=>'PPajaxsubmitform', 'data-save-div'=>'.new-entry-saved','data-add-table'=>'#lexicalEntriesIndexTable']) ?> 
			<?php
				//echo $this->Form->control('slug');
				$showtrashedval = 0;
				if(!EMPTY($finderoptions['deleted_view']))
				{
					$showtrashedval = $finderoptions['deleted_view'];
				}
				if($this->UserAuth->isAdmin()) 
				{
					$entrytype_options = ['word'=>'word','phrase'=>'phrase','particle'=>'particle'];
				}
				else
				{
					$entrytype_options = ['word'];
				}
				echo $this->Form->control('showtrashed', ['type'=>'hidden', 'value'=>$showtrashedval]);
				echo $this->Form->control('entry_type', ['options'=>$entrytype_options]);
				echo $this->Form->control(__('new word'), ['name'=>'name', 'id'=>'entryname', 'autocomplete'=>'off', 'value'=>'Mensch']);
				echo $this->Form->control('translated', ['autocomplete'=>'off', 'value'=>'An honourable person.']);
				
				if($this->UserAuth->isAdmin()) 
				{
					echo $this->Form->control('part_of_speech', ['options' => $valueSetArray['part_of_speech'], 'empty' => true, 'value'=>'Noun']);
					echo $this->Form->control('tags', ['type'=>'text', 'id'=>'entrytags']);
				}
				//echo $this->Form->control('language_id', ['options' => $languageslisted, 'empty' => true, 'id'=>'entrylanguages']);
				if($this->UserAuth->isAdmin()) 
				{
					//echo $this->Form->control('assets._ids', ['options' => $assets, 'multiple'=>'multiple']);
					//echo $this->Form->control('assets.model', ['type' => 'hidden', 'value'=>'Words']);
				}
				//echo $this->Form->control('coversound');
				//echo $this->Form->control('tag_count');
				//echo $this->Form->control('trashed', ['empty' => true]);
				//echo $this->Form->control('dictionaries._ids', ['options' => $dictionaries, 'id'=>'entrydictionaryids']);
				if($this->UserAuth->isAdmin()) 
				{
					/**/
					echo $this->Form->control('sense.definition', [	
						'type' => 'textarea',
						'label' => 'definition',
						'value' => 'An honorable, decent, stand-up person'
					]); 
					/**/
				}
				if($this->UserAuth->isAdmin() && FALSE) 
				{
					/**/
			?> 
					<div id="categoriesaccordion">
						  <div class="card">
							<div class="card-header">
							  <span class="mb-0"><a class="card-link" data-bs-toggle="collapse" href="#collapseCategoriesIds" style="margin:5px auto	;">
								Add Categories
									<span><?= $this->Html->icon('caret-down') ?></span>
								</a>
							  </span>
							</div>
							<div id="collapseCategoriesIds" class="collapse hide" data-parent="#categoriesaccordion">
							  <div class="card-body" style="padding:0px;">
								  <div id="core-sense-category-tree-div">
									  <div class="invisible d-none">
										<?php
										/**/
										/**/
										echo $this->Form->control('sense.classification_categories._ids', [
											'label' => false,
											'class' => 'classification-categories-select-opt-input',
											'multiple' => 'checkbox'
										]);
										/**/
										/**/
										?>
										</div>
									  <ul class="cd-accordion-menu">
										<?php
											echo $printedtreetry;
										?>
									  </ul>
								  </div>
							  </div>
							</div>
						  </div>
					</div>
			<?php
					/**/
				}
		/** /
		echo $this->Form->button(__('Submit'));
		/**/
		?>
	  </div>
      <div class="modal-footer modaladdrow-footer">
        <button type="button" class="btn btn-primary btn-new-entry-save">Save changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
		<?= $this->Form->end() ?> 
      </div>
	</div>
  </div>
</div> 
<div class="modal fade modaladdrow" id="wordlistsformmodal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Word List</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <?php
		$this->Form->setConfig('columns', [
			'sm' => [
				'label' => 4,
				'input' => 6,
				'error' => 2
			],
			'md' => [
				'label' => 3,
				'input' => 7,
				'error' => 2
			]
		]);
	   ?>
		<?= $this->Form->create(NULL, ['horizontal'=>true,'url'=>['controller'=>'WordLists','action'=>'add'],'id'=>'newwordlistsform', 'class'=>'ajaxsubmitform', 'data-save-div'=>'.word-lists-side-saved','data-add-table'=>'#wordlists-side-list']) ?> 

		    <?php
			    //echo $this->Form->control('user_id', ['options' => $users]);
			    //echo $this->Form->control('slug');
			    echo $this->Form->hidden('list_type', ['value'=>'misc_list', 'id'=>'entrylistlisttype']);
			    echo $this->Form->control('name', ['id'=>'entrylistname']);
			    echo $this->Form->control('description', ['id'=>'entrylistdescription']);
			    //echo $this->Form->control('word_list_id', ['options' => $wordListsList, 'id'=>'lexicalentries-wordlists-wordlistsids']);
			    /**
			    /* look into making lexicalEntries field autofill that pops up suggestions
			    /* as characters are entereds
			    /**/		
		    ?>
				<?php echo $this->Form->control('lexical_entries._ids', ['options'=> [], 'type'=>'select', 'label'=>false, 'multiple'=>true, 'class'=>'form-control form-control-chosen', 'data-placeholder'=>'Select word(s)']); ?>
		<?php
		/** /
		echo $this->Form->button(__('Submit'));
		/**/
		?>
		<?= $this->Form->end() ?> 
	  </div>
      <div class="modal-footer modaladdrow-footer">
        <button type="button" class="btn btn-primary btn-new-word-lists-save">Save changes</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
	</div>
  </div>
</div> 	

<script type="text/javascript">
var eventHandler = function(name) {
  return function() {
    console.log(name, arguments);
    $('#log').append('<div><span class="name">' + name + '</span></div>');
  };
};
var options = [];
var children = [];

//var $select = $('#lexical-entries-ids').selectize({
//  maxItems: null,
//  maxOptions: 25,
//  valueField: 'id',
//  labelField: 'name',
//  searchField: 'name',
//  sortField: {
//    field: 'sortorder',
//    direction: 'desc'
//  },
//  options: [],
//  onType: function(str){
//	$.ajax({
//		url: '/language-dictionary/lexical-entries/add-auto-complete',
//		method: 'get',
//		dataType: 'json',
//		data: {
//			term: str,
//			language: 3
//		},
//		beforeSend: function(xhr) {
//			//control.clearOptions();
//		},
//		complete: function(response) {
//		console.log(response.responseJSON);
//			$.each(response.responseJSON, function(index, value){
//				console.log(`${value.id} : ${value.name}`)
//				 control.addOption({
//					id: value.id,
//					name: value.name,
//					sortorder: value.sortorder
//				  });
//			});
//		},
//		error: function(e) {
//			alert("An error occurred: " + e.responseText.message);
//			console.log(e);
//		},
//    });
//  },
//  create: false
//});
$(document).ready(function(e) {
	
//var control = $select[0].selectize;
	$('body').on('submit', '.ajaxsubmitform', function(e) {
		e.preventDefault();
		var form = $(this);
		var addtable = form.data('add-table');
		var savediv = form.data('save-div');
		var formData = form.serialize();
		var finderarr = <?php echo json_encode($filterParams); ?>;
		for (var i = 0; i < finderarr.length; i++) {
		  formData.append('finderarr[]', finderarr[i]);
}
		var checker = [];
		for (var i = 0; i < formData.length; i++) {
		  checker.append('formData[]', formData[i]);
		}
		console.log(checker);
		// send form with ajax
		$.ajax({
			type: "get",
			url: form.attr('action'),
			datatype: 'html',
			data: formData,
			beforeSend: function(xhr) {
				xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
				//$('#pagination-container').hide(53);
				$("#loading").show(42);  
			},
			error: function( xhr )
			{
				$(savediv).html('<div style="color:red;">x'+xhr.msg+'</div>');
			},
			success: function( data )
			{
				$(savediv).html('<div style="color:green;">saved</div>');
				$(addtable+' tbody').prepend(data);
			},
			complete: function()
			{
				$('.row-multi-selector').hide(13); 
				$("#loading").hide(200);  
				form.trigger("reset");
			}
		});
	});
	<?php
		$formparams="";
		foreach($filterParams as $thiskey=>$thisval)
		{
			if(!is_array($thisval))
			{
				if($thiskey != 'language_id' && $thiskey != 'filters')
				{
				    if($thiskey == 'search_q' && !EMPTY($thisval))
				    {
					    $formparams .= "$('#qsearch').val('".$thisval."');\n";
				    }
				    if($thiskey == 'search_type' && !EMPTY($thisval))
				    {
					    $formparams .= "$('select[name=search_type] option').removeAttr('selected');\n";
					    $formparams .= "$('#search_type_".$thisval."').attr('selected', 'selected');\n";
				    }
				    else
				    {
//					    $formparams .= "$('#search_type_full').attr('selected', 'selected');\n";
				    }
				    if($thiskey == 'media_option' && !EMPTY($thisval))
				    {
					    $formparams .= "$('#search_media_options option').removeAttr('selected');\n";
					    $formparams .= "$('#media_option_".$thisval."').attr('selected', 'selected');\n";
				    }
				    else
				    {
					    $formparams .= "$('#media_option_all').attr('selected', 'selected');\n";
				    }
				    if($thiskey == 'search_part_of_speech' && !EMPTY($thisval))
				    {
					    $formparams .= "$('#search-parts-of-speech-options option').removeAttr('selected');\n";
					    $formparams .= "$('#search-parts-of-speech-options').find('option[value=".$thisval."]').attr('selected', 'selected');\n";
				    }
				    else
				    {
					    $formparams .= "$('#search-parts-of-speech-options').find('option[value=all]').attr('checked', true);\n";
				    }
			    }
			}
		}
		echo $formparams;
	?>
	// $(document).one('submit', '.ajaxsubmitform', function(e) {
	// 	e.preventDefault();
	// 	//e.stopPropagation();
	// 	var form = $(this);
	// 	var addtable = form.data('add-table');
	// 	var savediv = form.data('save-div');
	// 	var formData = form.serialize();
	// 	// send form with ajax
	// 	$.ajax({
	// 		type: "POST",
	// 		url: form.attr('action'),
	// 		datatype: 'html',
	// 		data: formData,
	// 		beforeSend: function(xhr) {
	// 			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	// 			//$('#pagination-container').hide(53);
	// 			$("#loading").show(42);  
	// 		},
	// 		error: function( xhr )
	// 		{
	// 			$(savediv).html('<div style="color:red;">x'+xhr.msg+'</div>');
	// 		},
	// 		success: function( data )
	// 		{
	// 			$(savediv).html('<div style="color:green;">saved</div>');
	// 			//$(addtable+' tbody').prepend(data);
	// 		},
	// 		complete: function()
	// 		{
	// 			$('.row-multi-selector').hide(13); 
	// 			$("#loading").hide(200);  
	// 			control.clearOptions();
	// 			form.trigger("reset");
	// 		}
	// 	});
	// });
		$('.btn-new-lexical-entries-word-lists-save').click(function(event){
			//event.preventDefault(); 
			var thismodal = $('#lexicalentrieswordlistsformmodal');
			var thisform = $("#newlexicalentrieswordlistsform");
			thismodal.modal('hide');
			thisform.trigger('submit');
		});
		$('.btn-new-word-lists-save').click(function(event){
			//event.preventDefault(); 
			var thismodal = $('#wordlistsformmodal');
			var thisform = $("#newwordlistsform");
			thisform.trigger('submit');
			thismodal.modal('hide');
		});
		$("#entryformmodal").one('click', '.btn-new-entry-save', function(event){
			event.preventDefault(); 
			var thisbtn = $(this);
			var thisform = $('#newentryform');
			var thismodal = $('#entryformmodal');
			thisform.trigger('submit');
			thismodal.modal('hide');
		});
});
</script>	    
