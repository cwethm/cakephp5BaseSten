<?php
	/**
	/*	search form for searching lexical entries in a dictionary
	/*	
	/**/ 
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>

	<div class="searchform" style="clear:both;">
<?php
	echo $this->Form->create(null, ['url'=>['plugin' => 'LanguageDictionary', 'controller' => 'Dictionaries', 'action' => 'view', 3], 'class'=>'search-form', 'id'=>'qsearchform'] );
	
	 echo $this->Form->hidden('search_dictionary', ['value'=>3]);
	 // You'll need to populate $authors in the template from your controller
	 //echo $this->Form->select('language_id', [ 1 => 'Secwepemctsin',2 => 'English'], ['id' => 'search_language_select', 'style' => 'background:black;color:white;height:30px;width:20%;margin:0;float:left']);
	 // Match the search param in your table configuration
	 echo $this->Form->input('q', [
				'prepend' => $this->Form->select('language_id', [ 1 => 'Secwepemctsin',2 => 'English'], ['id' => 'search_language_select']),
				'append' => $this->Form->button($this->Html->icon('search'), ['type' => 'submit']).$this->Form->button(__('Reset'), ['type' => 'reset','action' => 'index',  'class'=>'qresetclear'] ),
				'label' => false,
				'id' => 'qsearch', 'class' => 'inputpad', 'autocomplete' => 'off',
			]); 
		 echo $this->Form->hidden('search_options', ['id'=>'advanced_search_options_radio', 'value'=>'full_search'] ); 
	 /** //echo $this->Form->button(__('go'), ['type' => 'submit', 'style' => 'background:black;color:white;height:30px;margin:0;width:13%;padding:0px;']); 
		 echo $this->Form->button(__('Reset'), 
			['type' => 'reset','action' => 'index', 
			'style' => 'background:black;color:white;height:30px;margin:0;width:13%;padding:0px;',
			'class' => 'nomob', 'id'=>'resetclear']); 
			'class' => 'nomob', 'id'=>'resetclear']); 
	 echo "<div class='clear'></div>";
	/**/
	?> 
				<?php
				echo $this->Form->end();
				?>
	<script>
		/**/
	 $(function() {
		$('.inputpad').keypad({
				showOn: 'button', 
				//buttonImageOnly: true,
    			buttonImage: '/img/keyboard.svg',
    			keypadOnly: false,
    			separator: '|',
			   layout: ['á|é|g̓|g̓w|í|' + $.keypad.CLOSE, 'k̓|l̓|ll|m̓|n̓|ó|p̓', 'q̓|r̓|s̓|ts̓|t̓', 'ú|w̓|y̓|7|'+ $.keypad.SHIFT ], 
				prompt: 'click one to Add these letters'});
		});
	$('#search_language_select').change(function() {
		var enable = $(this).val() === '1'; 
		if (enable) {
			$('.keypad-trigger').show(); 
		} else {
			$('.keypad-trigger').hide(); 
		$('.inputpad').keypad('hide'); 
		} 
	});

	$('.inputpad').focus(function() {
		var enable = $('#search_language_select').val() === '1'; 
		$('.inputpad').keypad(enable ? 'show' : 'hide'); 
	});
 
	$( document ).ready(function() {

		$('.qresetclear').click( function(e){
			e.preventDefault();
			$(this).closest('Form').trigger("reset");         
					return false;
	});

  });
	</script>
	</div>