<div class="row">
<div class="col col-xs-6 col-lg-4"><?php
	echo $this->Form->button('i:plus add new form', ['class'=>'btn btn-success btn-plus btn-plus-form', 'data-target'=>'#myModal', 'data-table-name'=>'LanguageDictionary/forms' , 'data-item-id'=> $lexicalEntry->id, 'data-entry-id'=> $lexicalEntry->id, 'data-toggle'=>'modal']);
?>
</div>
<div class="col col-xs-6 col-lg-8">
	<div class="wordsaveddiv">&nbsp;</div>
</div>
</div>  
<script> 
$(document).ready(function() {
	$(".btn-plus-form[data-target='#myModal']").click(function(event) {
			event.preventDefault(); 

		var genModalBody = $('<div id="genModalContent"></div>');
		  var genModalForm = $( '<div></div>' ); 
		$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "addRelatedFormsRowsForm", "Forms", $lexicalEntry->part_of_speech, $lexicalEntry->id, $lexicalEntry->canonical_form->id  ]); ?>', function( data ) {
		  genModalForm.html( data ); 
		});
 
		genModalBody.append(genModalForm);
		$('#modal-body-gen').html(genModalBody);
	});
});
</script>
