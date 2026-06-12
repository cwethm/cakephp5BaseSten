
<div style="width:100%;padding:0px;" class="">
<?php echo $this->Form->create('Search', [
 			'id' => 'right_search_form',
 			'url' => ['action' => 'quick-search'],
 			'type' => 'get'
 		]);
	echo $this->Form->input('searchbox', ['id' => 'ssearchbox', 'class' => "SearchWidth ui-autocomplete-input", 'style' => 'padding-right:50px;width:144px;height:23px;' ]);
	echo $this->Form->submit('search', ['style' => 'margin-left:-50px;margin-top:-23px;height:23px;width:50px;float:right;']);
	echo $this->Form->hidden('viewtype', ['id' => 'rsearchview', 'value' => $viewtype]);
	//echo $this->Form->input('selecctallresourcetype', ['type' => 'checkbox', 'id' => 'selectallrestypes']);
	//echo $this->Form->input('resourcetype', ['multiple' => 'checkbox', 'options'=> ['Photogragh', 'Drawing', 'Books', 'audio recordings', 'video recordings', 'documents', 'Curriculum'] ]);
	//echo $this->Form->input('language', ['options'=> ['Secwepemctsin', 'English'] ]);
	echo $this->Form->controller('tags', ['id' => 'tagrsearch']);
	//echo $this->Form->input('asset_type_id', ['id' => 'assettypessearch', 'multiple' => 'checkbox', 'options' => $asstypes]);
	//echo $this->Form->control('after_date', ['type' => 'text', 'id' => 'searchfrom', 'class' => 'datepicker', 'style' => 'position: relative; z-index: 100000;']);
	//echo $this->Form->control('before_date', ['type' => 'text', 'id' => 'searchto', 'class' => 'datepicker', 'style' => 'position: relative; z-index: 100000;']);
	//echo $this->Form->button('clear dates', ['id' => 'clear-dates', 'style' => 'color:#131313;float:right;']);

	//echo $this->Form->input('earlydate', ['type'=> 'dateTime']);
	//echo $this->Form->input('recentdate', ['type'=> 'dateTime']);
	echo $this->Form->submit('search'); ?>

 <?= $this->Form->end() ?>
 
 <script>
function searchTags()
{
	var rtagindex = [];
	$( "#ssearchbox .tagit-label" ).each(function() {
	 tagindex.push($( this ).html() );
	 });
	 if(tagindex.length == 0)
	 {
		tagindex.push(",");		 
	 } 
}
		
$(document).ready(function(){
	 $("#asset-type-id-0").click(function(){
		 $('#right_search_form input:checkbox').not(this).prop('checked', this.checked);
	  });
		$('#right_search_form input:checkbox').prop('checked', true);
		$("#right_search_form").on( "submit", function( event ) {
			event.preventDefault();
			/* */	
    	  var form = $(this);
			$.ajax({
				type: 'get',
				url: form.attr("action"),
				data: form.serialize(),
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
				},
				success: function(response) {
					if (response) {
					}
					if (response) {
						$('#pagination-container').html(response);
					}
				},
				error: function(e) {
					console.log(e);
				},
				dataType: 'json',
				global: false
			});
	
		});
		
		
  $( function() {
    var dateFormat = "mm/dd/yy",
      from = $( "#searchfrom" )
        .datepicker({
          defaultDate: "+1w",
          changeMonth: true,
          numberOfMonths: 3
        })
        .on( "change", function() {
          to.datepicker( "option", "minDate", getDate( this ) );
        }),
      to = $( "#searchto" ).datepicker({
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 3
      })
      .on( "change", function() {
        from.datepicker( "option", "maxDate", getDate( this ) );
      });
 
    function getDate( element ) {
      var date;
      try {
        date = $.datepicker.parseDate( dateFormat, element.value );
      } catch( error ) {
        date = null;
      }
 
      return date;
    }
  } );
  
  
  
	$('#clear-dates').on('click', function () {
			event.preventDefault();
		 $( "#searchfrom" ).datepicker('setDate', null);
		 $( "#searchto" ).datepicker('setDate', null);
	});

		$("#tagrsearch").tagit({
			tagSource: <?= json_encode($commontags); ?>,
		  allowSpaces: true,
		  placeholderText: 'add tag'
		});
	
	

	});
		
 </script>
