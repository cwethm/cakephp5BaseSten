<?php
	/** /
	//user the datalist plugin to populate lists from lemon_attribute table
	// might need a way to specify conditions to filter lists
	/**/
	$propfields = [14=>'grammaticalNumber', 15=>'person'];
	$valueoptions = [
			14=>[
				'singular'=>'singular','plural'=>'plural','other_values'=>'other_values' 
			],
			15=>[
				'first' =>'first',
				'second' =>'second',
				'third' => 'third',
				'whatt'=>'what properties will we add'
			]
	];
	if(!EMPTY($lexicalEntry->canonical_form))
	{ 
			?>	
			<!-- // <h3>Canonical Form</h3> -->
<div class="bg-light p-1">
 <div style="float:left;"><?php
	echo $this->Form->button('i:plus add lexical property', ['class'=>'btn btn-primary btn-plus-linguistic-description', 'data-bs-target'=>'#myLdModal', 'data-table-name'=>'LanguageDictionary/linguistic-descriptions' ,	'data-bs-toggle'=>'modal', 'data-appendtable'=>'canonical-linguistic-description-table', 'data-form-id'=>$lexicalEntry->canonical_form->id]);
?></div><div style="margin-left:200px;" class="wordsaveddiv">&nbsp;</div>

   <div class="container-fluid m-0 p-0">
	
			<table class="table table-striped table-bordered table-condensed table-hover table-sm" id="canonical-linguistic-description-table" data-modal-target="#myModal">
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
					<td style="" class="bseditable d-none" data-field="LinguisticDescriptions[id]" data-item-id="<?php echo $prop->id; ?>"><?php echo $prop->id; ?></td>
						<td class="bseditable col-4" data-field="LinguisticDescriptions[lemon_attribute_id]" data-prop-id="<?php echo $prop->id; ?>" data-field-val="<?php echo $prop->lemon_attribute_id; ?>" data-field-show-val="<?php echo $prop->lemon_attribute->name; ?>" data-item-id="<?php echo $prop->id; ?>"><?= h($prop->lemon_attribute->name) ?></td> 
					<td class="bseditable col-7" data-field="LinguisticDescriptions[value]" data-prop-id="<?php echo $prop->id; ?>" data-field-pair-master="<?php echo $prop->lemon_attribute_id; ?>" data-item-id="<?php echo $prop->id; ?>"><?= h($prop->value) ?></td>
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
									<?= $this->Form->button('i:pen', ['class'=>'btn btn-success btn-edit dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#myModal', 'data-item-id'=>$prop->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$prop->id, 'data-appendtable'=>'canonical-linguistic-description-table', 'data-updaterow'=>'.bseditable[data-field=LinguisticDescriptions[value]][data-item-id='.$prop->id.']', 'data-updateaction'=>'update', 'data-lemon-id'=>$prop->lemon_attribute_id, 'data-form-id'=>$prop->form_id, ]) ?>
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
  </div>
</div>

<script>   
$(document).ready(function() {
	<?php
		echo $hideoption;
	?>
	$('#key_select').change( function(e) {
		e.preventDefault();
		var fkey = $(this).val();
		$('#key_text').val(fkey);
	}); 
	
    /**/
	$("#commonpropkeyid").change(function () {
        $("#commonpropvalue").children("optgroup").children().prop("disabled", "disabled").prop("selected", false);
        var arr = $(this).val();

        //get options that are not selected
        var arr1 = $('#commonpropkeyid option:not(:selected)');
        //get the ones that are selected
        var arr2 = $('#commonpropkeyid').find(":selected");

        for (var i = 0; i < arr.length; i++) {
            $("#commonpropvalue").children("optgroup[label='" + arr[i] + "']").children().prop("disabled", false).prop("selected", "selected").show();
        }

        //hide optgroups in subactivity
        for (var j = 0; j < arr1.length; j++) {
            $("#commonpropvalue").children("optgroup[label='" + arr1[j].value + "']").hide();
        }

        //show the ones that are selected
        for (var k = 0; k < arr2.length; k++) {
			$("#commonpropvalue").children("optgroup[label='" + arr2[k].value + "']").children().removeAttr("disabled");
            $("#commonpropvalue").children("optgroup[label='" + arr2[k].value + "']").show();
        }

        $("#commonpropvalue").focus();
    }); 
	$('#myModal').on('shown.bs.modal', function (e) {
	  // do something...  
	});
});
</script>
