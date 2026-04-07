function catTreeAncestors(accordionId)
{
	$('input[type="checkbox"].checkselected').prop('readonly', false);
	$('input[type="checkbox"].checkselected').prop('disabled', false);
	$(accordionId).find('input[type="checkbox"].checkselected').each(function(){
		var checkbox = $(this);
		var parentid = $(this).data('parentid');
		var selectopt = $('input.classification-categories-select-opt-input[type="checkbox"][value="'+parentid+'"]');
		var optchecker = $('input.groupchecked[type="checkbox"][data-folderid="'+parentid+'"]');
		var checkchecker = $('input.checkselected[type="checkbox"][data-folderid="'+parentid+'"]');
		if(checkbox.prop('checked'))
		{
			selectopt.prop('checked', true);
			checkchecker.prop('checked', true);
			checkchecker.prop('readonly', true);
			checkchecker.prop('disabled', true);
		}
	});
	return true;
}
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

function multiRowSelect(table, dataid, formfieldname)
{
    var id = 0;
    var tableHead =  $(table+' thead tr').find('th:first');        
    var checkAll = $('<input />', {
           type : 'checkbox',
           id : 'cb-selectAll',
           class: 'w3-check selectAllcb'
        }).appendTo($(tableHead)).hide();
    var tableRows =  $(table+' tr[data-'+dataid+']');
    //Take each founded table row to look for columns ('td')
    $(tableRows).each(function()
    {
       tdcheckrow = $(this).find('td:first');
        var rowid = $(this).data(dataid);
        //Take each founded column and append a checkbox
        thischecker = $('<input />', {
           type : 'checkbox',
           id : 'cb' + rowid,
           class: 'w3-check multicb',
           value : rowid
        }).data('data-row-id', rowid).appendTo($(tdcheckrow)).hide();
        id++;
    });
      var  checkerfield = $('<input />', {
           type : 'hidden',
           id : formfieldname,
           class: 'idsinputfield'
        });
    var   selecteddiv = $(table).after('<div id=\''+formfieldname+'-div\'></div>');
    $('#'+formfieldname+'-div').append(checkerfield);
    $('multicb.input[type=checkbox]').hide();
}
function selectAutoItem(item)
{
	var itemid = item.value;
	$('#search_type_by_entry_id').prop('selected', true);
	$('#search-entry-by-id-hidden-field').val(itemid);
	$('#qsearch').val(item.value);
	$("#qsearchform").trigger("submit");  
	return true;
}
function insertAtCaret(areaId,text) 
{
    var txtarea = document.getElementById(areaId);
    var scrollPos = txtarea.scrollTop;
    var strPos = 0;
    var br = ((txtarea.selectionStart || txtarea.selectionStart == '0') ? 
	    "ff" : (document.selection ? "ie" : false ) );
    if (br == "ie") { 
	    txtarea.focus();
	    var range = document.selection.createRange();
	    range.moveStart ('character', -txtarea.value.length);
	    strPos = range.text.length;
    }
    else if (br == "ff") strPos = txtarea.selectionStart;
    const hasmap = new Map([
       [' ̓'],[' ̀'],[' ́'], [' '], [''], ['A̓'], ['B̓'], ['C̓'], ['D̓'], ['E̓'], ['F̓'], ['G̓'], ['H̓'], ['I̓'], ['J̓'], ['K̓'], ['L̓'], ['M̓'], ['N̓'], ['O̓'], ['P̓'], ['Q̓'], ['R̓'], ['S̓'], ['T̓'], ['U̓'], ['V̓'], ['W̓'], ['X̓'], ['Y̓'], ['Z̓'], ['Á'], ['B́'], ['Ć'], ['D́'], ['É'], ['F́'], ['Ǵ'], ['H́'], ['Í'], ['J́'], ['Ḱ'], ['Ĺ'], ['Ḿ'], ['Ń'], ['Ó'], ['Ṕ'], ['Q́'], ['Ŕ'], ['Ś'], ['T́'], ['Ú'], ['V́'], ['Ẃ'], ['X́'], ['Ý'], ['Ź'], ['À'], ['B̀'], ['C̀'], ['D̀'], ['È'], ['F̀'], ['G̀'], ['H̀'], ['Ì'], ['J̀'], ['K̀'], ['L̀'], ['M̀'], ['Ǹ'], ['Ò'], ['P̀'], ['Q̀'], ['R̀'], ['S̀'], ['T̀'], ['Ù'], ['V̀'], ['Ẁ'], ['X̀'], ['Ỳ'], ['Z̀'], ['a̓'], ['b̓'], ['c̓'], ['d̓'], ['e̓'], ['f̓'], ['g̓'], ['h̓'], ['i̓'], ['j̓'], ['k̓'], ['l̓'], ['m̓'], ['n̓'], ['o̓'], ['p̓'], ['q̓'], ['r̓'], ['s̓'], ['t̓'], ['u̓'], ['v̓'], ['w̓'], ['x̓'], ['y̓'], ['z̓'], ['á'], ['b́'], ['ć'], ['d́'], ['é'], ['f́'], ['ǵ'], ['h́'], ['í'], ['j́'], ['ḱ'], ['ĺ'], ['ḿ'], ['ń'], ['ó'], ['ṕ'], ['q́'], ['ŕ'], ['ś'], ['t́'], ['ú'], ['v́'], ['ẃ'], ['x́'], ['ý'], ['ź'], ['à'], ['b̀'], ['c̀'], ['d̀'], ['è'], ['f̀'], ['g̀'], ['h̀'], ['ì'], ['j̀'], ['k̀'], ['l̀'], ['m̀'], ['ǹ'], ['ò'], ['p̀'], ['q̀'], ['r̀'], ['s̀'], ['t̀'], ['ù'], ['v̀'], ['ẁ'], ['x̀'], ['ỳ'], ['z̀']
    ]);
    var front = (txtarea.value).substring(0,strPos);  
    var back = (txtarea.value).substring(strPos,txtarea.value.length); 
    var curchar = front.substring(front.length-2,front.length);
    if(!hasmap.has(curchar) )
    {
     console.log(curchar+" added");
        txtarea.value=front+text+back;
        strPos = strPos + text.length;
        if (br == "ie") { 
	        txtarea.focus();
	        var range = document.selection.createRange();
	        range.moveStart ('character', -txtarea.value.length);
	        range.moveStart ('character', strPos);
	        range.moveEnd ('character', 0);
	        range.select();
        }
        else if (br == "ff") {
	        txtarea.selectionStart = strPos;
	        txtarea.selectionEnd = strPos;
	        txtarea.focus();
        }
        txtarea.scrollTop = scrollPos;
    }
    else
    {
        console.log(curchar+" not added");
    }
}
	$('.inputpad').focus(function() {
		var enable = $('#search_language_select').val() === '1'; 
		$('button.keypad-trigger').keypad(enable ? 'show' : 'hide'); 
	});
	$('#removeKeypad').click(function() {
		var destroy = $(this).text() === 'Remove'; 
		$(this).text(destroy ? 'Re-attach' : 'Remove'); 
		$('.inputpad').keypad(destroy ? 'destroy' : {}); 
	});
$(document).ready(function() {
//    $(document).on("click", ".btn-ld-delete" function(e){
//        e.preventDefault();
//        var thisA = $(this);
//        var thistr = $(thisA).closest('tr');
//        $.ajax({
//          beforeSend: function( xhr ) {
//             $(thistr).css('opacity', 0.3).addClass('disabled');
//          },
//          url: thisA.href,
//          type: 'delete',
//        }),
//        }).done(function() {
//              $( thistr ).css('opacity', 1).removeClass( "disabled" );
//        }).success(function() {
//              $( thistr ).remove();
//    });
    /** /
    * add linguisticDescription to canonical
    /**/
    
		/** / trying generic bs edit /**/
		$(".trashActionLink[data-bs-target='delete-trash']").click( function(event) {
			event.preventDefault(); 
			var wordid = $(this).data('item-id');
			if(confirm('Are you sure you want to delete #'+$(this).data('bs-word')+'?'))
			{
				trashItem(this);
				$(".entry-list-row [data-row-id='"+$(this).data('item-id')+"']").removeClass("hide");
			}
			else
			{
				return false;
			}
		});
		/** / trying generic bs edit /**/
		$(document).one("click", ".deleteActionLink[data-bs-target='ajax-delete']", function(event) {
			event.preventDefault(); 
			var wordid = $(this).data('item-id');
		        var thisHref = $(this).attr('href');
		        if (!thisHref) {
			        return false;
		        }
			if(confirm('Are you sure you want to delete #'+$(this).data('bs-word')+'?'))
			{
				deleteItem(this);
				
//		        $.ajax({
//                     url: thisHref,
//                     type: "POST",
//                     data: {
//                             "id": wordid
//                           }
//                  })
			}
			else
			{
				return false;
			}
		});
		$(document).on("click", ".btn-ld-delete[data-bs-target='delete']", function(event) {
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
	$(document).on("click", ".btn-plus-linguistic-description", function(event) {
			event.preventDefault(); 
		var thisbtn = $(this);
		var modalBody = $('<div id="modalLDContent"></div>');
			$('#linguisticdescriptions-form-id').val(thisbtn.data('form-id'));
			$('#linguisticdescriptions-lexical-entries-id').val(thisbtn.data('lexical-entry-id'));
			$('#linguisticdescriptions-lemon-attribute-id').find('option').show();
			$('#linguisticdescriptions-lemon-attribute-id').find('option.hide'+thisbtn.data('form-id')).hide();
		  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/linguistic-descriptions/add/" method="post" data-updateaction="addnew" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');
		  var num = $('.linguistic-descriptions-input').closest('div.searchBlock select').prop("id");
		$('.linguistic-descriptions-input').closest('div.searchBlock').clone(true,true).prop('id', 'formaccordionprops'+num ).appendTo(modalForm);
 
		modalBody.append(modalForm);
		$('#myLdModal .modal-body').html(modalBody);
	});
	
	var myLdModalEl = document.getElementById('myLdModal')
    $(document).on('hide', 'div.modal', function (event) {
      // do something...
		$('.modal-body').html('');
    })
	/** / trying generic bs edit /**/
	$(document).on("click", ".btn-ld-edit", function(e) {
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
	  var modalBody = $('<div id="modalLDContent"></div>');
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
				$.get( $(thisrow).data('valueseturl')+"/"+columnFieldPairMaster[i]+"/"+columnValues[i]+"/"+$(thisrow).data('canonical-iten-id')+"/"+$(thisrow).data('translated-iten-id'), function( data ) {
				  $("."+$(thisrow).data('item-id')+columnFieldNames[i].replace(/([^a-z0-9]+)/gi, "-")).append( data ); 
				});	
				break;
			   case 'default':
				var inputfield = '<input class="form-control" name="'+columnFieldNames[i]+'" id="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" />';
				formGroup.append(inputfield); 
		   }
	  });
	   modalForm.append(formGroup);
	  modalBody.append(modalForm);
	  $('#myLdModal .modal-body').html(modalBody);
	  /**/
	});
    
var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
  return new bootstrap.Popover(popoverTriggerEl)
})
	$('#qsearchLoadingId').hide();
//    $(document).on("click", "#advanced-slide", function(){
//        var thisbtn = $(this);
//        $("#advanced-card").toggle();
//        thisbtn.toggleClass('active');
//    });
//	$('#search_language_select').change(function(){
//		var thislang = $(this).val();
//		$(".btn-langid").removeClass('active');
//		$(".btn-langid[data-langid="+thislang+"]").addClass('active');
//	});
	$('.letterlist>li>a').click( function( event ) {
		event.preventDefault(); 
		$("#qsearch").val($(this).data('starts'));
		$("#search_type_starts[value=starts").prop('checked', true);
		$("#search_language_select option[value="+$(this).data('language')+"]").prop('checked', true);
		var fdata = $('#qsearchform').serialize();
		var thisHref = $(this).attr('href');
		if (!thisHref) {
			return false;
		}
		$('#qsearchform').trigger('submit');
	});
	$('.qresetclear').click( function(e){
		e.preventDefault();
		$(this).closest('Form').trigger("reset");         
			$("#startswithsearch").val(0);
			$("#media_search_options_radio").val(0);
			//$(this).closest('Form').find("input[type=text], textarea").val("");
   	  		var form = $("#qsearchform");
   	  		form.trigger("reset");
			form.find("input[type=text], textarea").val("");
			form.find("input[type=radio]").prop('selected', false);
			form.find("input[type=radio]").prop('checked', false);
			form.find("select option").prop('selected', false);
			form.find("input[type=radio]").prop('selected', false);
			$("#search-wordLists-in option").prop("selected", false);
			form.find("input[type=radio]").filter("[data-default-selected]").prop('selected', true);
			form.find("input[type=radio]").filter("[data-default-checked]").prop('checked', true);
				var thisHref = form.attr('action');
				if (!thisHref) {
					return false;
				} 
		$("#qsearchform").trigger("submit");  
				return false;
	});	
/**/
    $('.multicb').click( function(){
	    var idsList = "";
	    var idsArr = [];
	    var rowsSelected = 0;
	    $('input.multicb:checked').each(function(index){
		    idsList += $(this).val()+",";
		    rowsSelected = 1;
	    })
	    $('.idsLog').html('');
	    $('.idsLog').html(idsList);
	    $('.idsinputfield').val(idsList);
    });
    $('.selectAllcb').click( function(){
	    var idsList = "";
	    var idsArr = [];
	    var rowsSelected = 0;
	    if ($("input.multicb:checkbox:checked").length > 0)
        {
            // any one is checked
            $('input.multicb').prop('checked', false);
        }
        else
        {
           // none is checked
            $('input.multicb').prop('checked', true);
        }
	    $('input.multicb:checked').each(function(index){
		    idsList += $(this).val()+",";
		    rowsSelected = 1;
	    })
	    $('.idsLog').html('');
	    $('.idsLog').html(idsList);
	    $('.idsinputfield').val(idsList);    
    });
	$("#qsearchform").on('submit', function (event) {
		event.preventDefault(); //serializing the form    
    	//var ajaxdata = $("#qsearchform").serializeArray();
		$('#adv_search_accordion').accordion({
				active: false 
			});
  		var form = $(this);
		var thisHref = form.attr('action');
		if (!thisHref) {
			return false;
		}
		$.ajax({
				type: 'post',
				url: thisHref,
				data: form.serialize(),
				headers: {
					'X-CSRF-Token': Cookies.get('csrfToken'),
					'Content-type': 'application/x-www-form-urlencoded'
				},
				processData: false,  // tell jQuery not to process the data
				contentType: false,   // tell jQuery not to set contentType
				beforeSend: function(xhr) {
					//xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
          			//xhr.setRequestHeader("X-CSRF-Token", $('[name="_csrfToken"]').val());
					//$('#pagination-container').html('');
					$("#loading").show(20); 
				},
				success: function(response) {
					if (response.error) {
						alert(response.error);
					}
					if (response) {
						$('#pagination-container').html(response);
					}
				},
				error: function(e) {
					alert("An error occurred: " + e.responseText.message);
					console.log(e);
				},
				complete: function(string){
					$("#pagination-container").show(200);  
					$("#loading").hide(200);  
				}
			});
		$("#pagination-container").fadeTo(200, 1);
		return false; 
	});
	
	
    $(document).on('hide', 'div#delconfirm', function (event) {
      // do something...
		$form.find('#rushoer').html('');		
    })
	
$('button[data-name="sendToTrash"][value="delete"]').on('click', function(e) {
      e.preventDefault();
      var form = $(this).closest('form');
      $(form).find('#rushoer').html('delete '+$(this).data('bs-word')+'?');
      $('#delconfirm').modal({
          backdrop: 'static',
          keyboard: false
      })
      .on('click', '#delete', function(e) {
         deleteItem($this.closest('tr.entry-list-row'));
        $('#delconfirm').modal.model('hide');
        });
      $("#cancel").on('click',function(e){
       e.preventDefault();
       $('#delconfirm').modal.model('hide');
      });
    $(form).find('#rushoer').html();
    });
});
	


