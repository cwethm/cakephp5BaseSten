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
	echo $this->Form->create(null, ['url' => ['action' => 'view', 3], 'class'=>'search-form', 'id'=>'qsearchform'] );
	
	 // You'll need to populate $authors in the template from your controller
	 //echo $this->Form->select('language_id', [ 1 => 'Secwepemctsin',2 => 'English'], ['id' => 'search_language_select', 'style' => 'background:black;color:white;height:30px;width:20%;margin:0;float:left']);
	 // Match the search param in your table configuration
	 echo $this->Form->input('q', [
				'prepend' => $this->Form->select('language_id', [ 1 => 'Secwepemctsin',2 => 'English'], ['id' => 'search_language_select']),
				'append' => $this->Form->button($this->Html->icon('search').__('Search'), ['type' => 'submit', 'class'=>'ui-state-default']).$this->Form->button(__('Reset'), ['type' => 'reset','action' => 'index',  'class'=>'qresetclear ui-state-default'] ),
				'label' => false,
				'id' => 'qsearch', 'class' => 'inputpad', 'autocomplete' => 'off',
			]); 
	 echo $this->Form->input('starts_with', ['type'=>'hidden', 'id'=>'startswithsearch', 'default'=>0]);
	 /** //echo $this->Form->button(__('go'), ['type' => 'submit', 'style' => 'background:black;color:white;height:30px;margin:0;width:13%;padding:0px;']); 
		 echo $this->Form->button(__('Reset'), 
			['type' => 'reset','action' => 'index', 
			'style' => 'background:black;color:white;height:30px;margin:0;width:13%;padding:0px;',
			'class' => 'nomob', 'id'=>'resetclear']); 
			'class' => 'nomob', 'id'=>'resetclear']); 
	 echo "<div class='clear'></div>";
	/**/
	?>
		<div class='nomob' id='adv_search_accordion'>
			<h3>advanced search</h3>
			<div><p>
				<div id='searchoptionradios'>
					<?php 	 
					echo $this->Card->startGroup();
					echo $this->Card->create();
					echo $this->Card->header('search_options'); 
					echo $this->Card->body();  
						 echo $this->Form->radio('search_options', [ ['text'=>'full search','value'=>'full_search', 'selected'=>true, 'checked'=>'checked' ], ['text'=>'ends with(up to 5 letters)','value'=>'ends_with'], ['text'=>'starts with(up to 5 letters)','value'=>'starts_with'],  ['text'=>'contains','value'=>'contains' ],  ['text'=>'exact match','value'=>'exact' ],  ['text'=>'search tags','value'=>'tag_search' ]], ['id'=>'advanced_search_options_radio'] ); 
					echo $this->Card->end();
						  
					echo $this->Card->create('', ['collapsible'=>true]);
					echo $this->Card->header(__('Secwepemc Word Starts With... ')); 
					echo $this->Card->body();  
					?>
						<ul class="letterlist">
							<?php		
								if(EMPTY($alphabet))
								{		
									//$alphabet = ['a', 'c', 'e', 'g', 'g̓', 'h', 'i', 'k', 'k̓', 'l', 'l̓', 'll', 'm', 'm̓', 'n', 'n̓', 'o', 'p', 'p̓', 'q', 'q̓', 'r', 'r̓', 's', 't', 'ts', 't̓', 'ts̓', 'u', 'w', 'w̓', 'x', 'y', 'y̓', '7'];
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
					<?php
					echo $this->Card->end();
						   
					echo $this->Card->create('', ['collapsible'=>true]);
					echo $this->Card->header('media_options'); 
					echo $this->Card->body();  
						 echo $this->Form->radio('media_options', [ ['text'=>'all','value'=>'all', 'selected'=>true, 'checked'=>'checked' ], ['text'=>'has media','value'=>'mediaonly'], ['text'=>'no media','value'=>'nomedia'],  ['text'=>'has cover image','value'=>'hasimage' ],  ['text'=>'no image','value'=>'noimage' ],  ['text'=>'has sound','value'=>'hasaudio' ],  ['text'=>'no sound','value'=>'noaudio' ]], ['id'=>'media_search_options_radio'] ); 
					echo $this->Card->end();
						   
					$partsofspeech = $valueSetArray['part_of_speech'];
					array_unshift($partsofspeech, ['all'=>'all']);
					
					echo $this->Card->create();
					echo $this->Card->header('part of speech'); 
					echo $this->Card->body();  
						 echo $this->Form->control('search_part_of_speech', ['options'=>$partsofspeech, 'id'=>'search-parts-of-speech-options-radio'] ); 
					echo $this->Card->end();
						     
					
					echo $this->Card->endGroup();
				echo $this->Form->button($this->Html->icon('search').__('Search'), ['type'=>'submit',  'class'=>'ui-state-default']);
				echo $this->Form->button(__('Reset'), ['type' => 'reset','action' => 'index',  'class'=>'qresetclear ui-state-default'] );
						 
					  ?>
				</div>
					
			</p></div>
		</div>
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
			   layout: ['a̓|e̓|g̓|g̓w|i̓|' + $.keypad.CLOSE, 'k̓|l̓̓|ll|m̓|n̓|o̓|p̓', 'q̓|r̓|s̓|ts̓|t̓', 'u̓|w̓|y̓|7|'+ $.keypad.SHIFT ], 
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

		$("#search-dictionaries-not-in option").click( function(e){
			var clickid = $(this).val();
			$("#search-dictionaries-in option:selected[value="+clickid+"]").prop("selected", false);
		});
		$("#search-dictionaries-in option").click( function(e){
			var clickid = $(this).val();
			$("#search-dictionaries-not-in option:selected[value="+clickid+"]").prop("selected", false);
		});
		$( "#adv_search_accordion" ).accordion({
			   collapsible: true,
			   heightStyle: "content", 
			   active: false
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
			$("#search-wordLists-in option").prop("selected", false);
				var thisHref = form.attr('action');
				if (!thisHref) {
					return false;
				} 
		$("#qsearchform").trigger("submit");  
				return false;
	});
			$("#qsearchform").on('submit', function (event) {
				event.preventDefault(); 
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
						processData: false,  // tell jQuery not to process the data
						contentType: false,   // tell jQuery not to set contentType
						beforeSend: function(xhr) {
							xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
							//$('#pagination-container').html('');
							$("#loading").show(20); 
						},
						success: function(response) {
							if (response.error) {
								alert(response.error);
								console.log(response.error);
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
      });
	</script>
</div>