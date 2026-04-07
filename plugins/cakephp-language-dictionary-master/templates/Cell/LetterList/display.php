<?php
/***************************** /
/* list of links to dictionary arranged by first letter
/* only shows letters that have words beginning with it
/************************** /**/
?>
<ul class="letterlist">
	<?php		
		if(EMPTY($alphabet))
		{
			$alphabet = $distinctFirstLetters;
		}
		if(!EMPTY($alphabet))
		{
			foreach($alphabet as $letter)
			{
				echo "<li>".$this->Html->link( h($letter) , [ 'plugin' => 'LanguageDictionary', 'controller' => 'LexicalEntries', 'action' => 'index'], ['data-language' => 1, 'data-starts' => $letter])."</li>"; 
			}
		}
	 ?>
</ul>
<script>

$(document).ready(function() {
    $('.letterlist>li').on('click', 'a', function( event ) {
	    event.preventDefault(); 
	    $("#qsearch").val($(this).data('starts'));
	    $("#search_type_starts").prop('selected', true);
	    $("#search_language_select option[value="+$(this).data('language')+"]").prop('checked', true);
	    var fdata = $('#qsearchform').serialize();
	    
	    var thisHref = $(this).attr('href');
	    if (!thisHref) {
		    return false;
	    }
	    $('#homeqsearchform').trigger('submit');
    });
});
</script>
