<?php 	 
	$formoptions = [];
	foreach($lexicalEntry->forms as $thisform)
	{
		$formoptions[$thisform->id] = $thisform->form_type." - ".substr($thisform->written_representation, 0, 14);
	}
?>
<div style="clear:both;"></div>
	<?php
	echo $this->Panel->create();
	echo $this->Panel->header(); ?>
		<h3><?= __('Add Common Fields') ?></h3>
	<?php
	echo $this->Panel->body(); ?>
		<div> 
			<fieldset>
			<?php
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
				echo $this->Form->create($lexicalEntry,['horizontal'=>true]);
				echo $this->Form->control('linguistic_descriptions.0.form_id', ['label'=>'Word Form', 'options' => $formoptions]);
				echo "<div style=\"clear:both;\"></div>";
				echo $this->Form->hidden('linguistic_descriptions.0.class_model', ['value' => 'LexicalEntries']);
				echo $this->Form->control('linguistic_descriptions.0.lemon_attribute_id', ['options'=>$propfields, 'empty' => 'choose Property to add', 'id'=>'commonpropkeyid' ]);  
				echo "<div style=\"clear:both;\"></div>";
				echo $this->Form->control('linguistic_descriptions.0.value', ['empty'=>'choose value', 'id'=>'commonpropvalue', 'options'=>$valueoptions]);
			?>
			</fieldset> 
				<?= $this->Form->button(__('Submit')) ?>
				<?= $this->Form->end() ?>	
		</div>
	<!-- //
	// !-->
	<?php
	echo $this->Panel->end();
	if($lexicalEntry->part_of_speech == "Verb")
	{
		echo $this->Panel->create();
		echo $this->Panel->header();
		?><h3><?= __('Verb Properties') ?></h3>
		<?php
		echo $this->Panel->body(); ?>
			<div> 
				<fieldset>
				<?php
					$verbfields = [17=>'valency',16=>'tense',18=>'aspect',19=>'case'];
					$valueoptions = [
							17=>[
								'Transitive'=>'Transitive','Intransitive'=>'intransitive','ditransitive'=>'ditransitive','Tritransitive'=>'Tritransitive'
							],
							16=>[
								'past'=>'past',
								'present'=>'present',
								'future'=>'future',
							], 
							18 => [
								'progressive' => 'progressive'
							],
							19=>[
								'benefactive'=>'benefactive'
							]
					];	
				echo $this->Form->create($lexicalEntry,['horizontal'=>true]);
				echo $this->Form->control('linguistic_descriptions.1.form_id', ['label'=>'Word Form', 'options' => $formoptions]);
				echo $this->Form->hidden('linguistic_descriptions.1.class_model', ['value' => 'Forms']);
					echo $this->Form->select('linguistic_descriptions.1.lemon_attribute_id', $verbfields, ['empty' => 'choose Property to add', 'id'=>'verbpropkeyid' ]);  
					echo $this->Form->select('linguistic_descriptions.1.value', $valueoptions ,['empty'=>'choose value', 'id'=>'verbpropvalue']);
				?>
				</fieldset> 
				<?= $this->Form->button(__('Submit')) ?>
				<?= $this->Form->end() ?>	
			</div>
		<?php
		echo $this->Panel->end();
	}
	?>	 
<script> 
	$('#key_select').change( function(e) {
		e.preventDefault();
		var fkey = $(this).val();
		$('#key_text').val(fkey);
	}); 
$(document).ready(function () {
	
	$("#commonpropvalue").children("optgroup").hide();
	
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
    /**/
	$("#verbpropkeyid").change(function () {
        $("#verbpropvalue").children("optgroup").children().prop("disabled", "disabled").prop("selected", false);
        var arr = $(this).val();

        //get options that are not selected
        var arr1 = $('#verbpropkeyid option:not(:selected)');
        //get the ones that are selected
        var arr2 = $('#verbpropkeyid').find(":selected");

        for (var i = 0; i < arr.length; i++) {
            $("#verbpropvalue").children("optgroup[label='" + arr[i] + "']").children().prop("disabled", false).prop("selected", "selected").show();
        }

        //hide optgroups in subactivity
        for (var j = 0; j < arr1.length; j++) {
            $("#verbpropvalue").children("optgroup[label='" + arr1[j].value + "']").hide();
        }

        //show the ones that are selected
        for (var k = 0; k < arr2.length; k++) {
			$("#verbpropvalue").children("optgroup[label='" + arr2[k].value + "']").children().removeAttr("disabled");
            $("#verbpropvalue").children("optgroup[label='" + arr2[k].value + "']").show();
        }

        $("#verbpropvalue").focus();
    });
	/**/
});
</script> 