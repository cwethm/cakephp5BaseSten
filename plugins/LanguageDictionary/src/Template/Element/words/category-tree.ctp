<div class="invisible d-none">
<?php
	/**/
	echo $this->Form->control('classification_categories._ids', [
		'type' => 'select',
		'options' => $classificationCategories,
		'label' => false,
		'class' => 'classification-categories-select-opt-input',
		'multiple' => 'checkbox'
	]);
	/**/
?>
</div>
<ul class="cd-accordion-menu">
	<?php
		echo $printedtreetry;
	?>
</ul>
<?php
	/**/
?>
 <script> 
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
jQuery(document).ready(function(){
	<?php
		foreach($formdata as $formrow => $ison)
		{
			if(preg_match('/^group-\d/', $formrow))
			{
				echo "$('#".$formrow."').click();\n";
			}
		}
	?>
	var accordionsMenu = $('.cd-accordion-menu');
			catTreeAncestors(accordionsMenu);

	if( accordionsMenu.length > 0 ) {
		
		accordionsMenu.each(function(){
			var accordion = $(this);
			//detect change in the input[type="checkbox"] value
			accordion.on('change', 'input[type="checkbox"].checkselected', function(){
				var checkbox = $(this);
				var folderid = $(this).data('folderid');
				var selectopt = $('input.classification-categories-select-opt-input[type="checkbox"][value="'+folderid+'"]');
				var optchecker = $('input[type="checkbox"][value="'+folderid+'"].groupchecked');
				console.log(checkbox.prop('readonly'));
				if( selectopt.prop('checked') ) 
				{
					optchecker.siblings('ul').attr('style', 'display:none;').slideDown(300);  
					selectopt.prop('checked', checkbox.prop('checked')); 
					optchecker.prop('checked', selectopt.prop('checked')); 
				}
				else
				{
					optchecker.siblings('ul').attr('style', 'display:block;').slideUp(300);  
					selectopt.prop('checked', checkbox.prop('checked'));
					optchecker.prop('checked', selectopt.prop('checked')); 
				}
				var form = $('#edit-core-sense-form');
				var formData = form.serialize();
				// send form with ajax
				$.ajax({
					type: "POST",
					url: form.attr('action'),
					datatype: 'json',
					data: formData,
					error: function( xhr )
					{
						$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
					},
					success: function( data )
					{
						$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
						$('#core-sense-category-tree-div').html(data);
					},
					complete: function()
					{
						catTreeAncestors(accordionsMenu);
					   $('.wordsaveddiv').hide(900);
					}
				});
			});
		});
	}
});
</script> <!-- end -->