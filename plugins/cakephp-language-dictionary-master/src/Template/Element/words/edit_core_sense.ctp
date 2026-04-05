<?php
/**
 * editCoreSense 
 *	
 */
 ?>
<div class="card bg-primary">
<?php
	echo $this->Form->create($lexicalEntry->sense, ['url'=>[ 'controller'=>'senses', 'action'=>'edit', $lexicalEntry->sense->id, 'category-tree'], 'id'=>'edit-core-sense-form']);
?>
  <div class="card-header text-white py-0"><h5 class="p-2"><?php
		echo $this->Form->button('save <span class=\'wordsaveddiv\'></span>', [
				'type' => 'button',
				'label' => false,
				'class' => 'btn btn-success form-save float-end b-2 p-1 m-1'
		]);
	?>sense form</h5></div>
  <div class="card-body p-2"> 
  <div class="bg-light p-3">
  
	<?php 
		echo $this->Form->hidden('slug', [
			'label' => false,
			'readonly' => true
		]);
		echo $this->Form->input('definition', [	
			'type' => 'textarea',
			'label' => 'definition',
		]); 
	?> 
	<div class="input-group mb-3 d-none">
	  <div class="input-group-prepend">
		<span class="input-group-text">reference</span>
	  </div>
	  <input type="text" class="form-control" placeholder="reference URI" name="Sense.reference">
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
		<?php echo $this->Form->end(); ?>
	</div>  
	<div>
	<div class="mt-2 p-3 col-12 bg-primary text-white rounded">
		<h4 class="">keywords/categories</h4> 
		<p class="bg-light" data-bs-toggle='tooltip' title='Use the nested checkbox list below to add/remove categories'><?php
			if(!EMPTY($lexicalEntry->sense->classification_categories))
			{
			    foreach($lexicalEntry->sense->classification_categories as $keyword)
			    {
				    echo "<span class='badge bg-success m-2 p-2' data-bs-toggle='tooltip' title='Use the nested checkbox list below to add/remove categories'>".$keyword->name."</span>";
			    }
			}
			else
			{
			    echo "<span class='badge bg-danger m-2 p-2'>no categories selected yet</span>";
			}
			?></p>
	</div>
	</div>
	<?php
	echo $this->Form->create(null, ['url'=>"#", 'id'=>'sense-categories-form']);
?>
							<div id="categoriesaccordion">
							  <div class="card">
								<div class="card-header">
								  <span class="mb-0"><a class="card-link" data-bs-toggle="collapse" href="#collapseCategoriesIds" style="margin:5px auto	;">
								  		click to Add/Edit Categories from nested taxonomy
										<span><?= $this->Html->icon('caret-down') ?></span>
									</a>
								  </span>
								</div>
								<div id="collapseCategoriesIds" class="collapse hide" data-parent="#categoriesaccordion">
								  <div class="card-body" style="padding:0px;">
									  <div id="core-sense-category-tree-div">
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
		//echo $this->Form->control('classification_categories._ids', ['options' => $classificationCategories]);
		echo $this->Form->end();
	?>
	</div> 
	<br><br>
	
											<?php
												//echo print_r($printedtreetry);
											?>
  </div>
<script> 	
jQuery(document).ready(function(){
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
</div> 
