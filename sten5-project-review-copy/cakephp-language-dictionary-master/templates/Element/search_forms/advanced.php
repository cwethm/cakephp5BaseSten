<?php
	/**
	/*	search form for searching lexical entries in a dictionary
	/*	
	/**/ 
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>
	<div class="m-0 mb-2">
				
		<!-- //
			// basic search box with submit button
			// language selection, and reset button
			// -->
			<form name="qsearchform" id="qsearchform" action="/language-dictionary/lexical-entries/index" method="POST">

			<div class="input-group m-0 p-0">
                <div id="q-search-field-div" class="col col-sm-12 m-0 p-0">
                    <div class="form-group text m-0 p-0">
                        <div class="input-group m-0 p-0">
                            <span class="input-group-addon">
                                <select name="language_id" class="form-control" id="search_language_select">
                                    <option data-default='selected' value="1">Secwepemctsin</option>
                                    <option value="2">English</option>
                                    <option value="3">both</option>
                                </select>
                            </span>
                            <input type="text" name="search_q" class="form-control inputpad" id="qsearch" autocomplete="off">
                            <span class="input-group-addon">
                                <span id="qsearchLoadingId" class="searchLoadingImage" style="display: none;">
                                    <img src="/usermgmt/img/loading-circle.gif" alt="">
                                </span>
                                <button type="submit" class="ui-state-default btn btn-default">
                                   <?= $this->Html->icon('search') ?> Search
                                </button>
                                <button type="button" class="ui-state-default btn btn-default" id="autoOnOffButton">enable auto</button>
                                <button type="reset" action="index" class="qresetclear ui-state-default btn btn-default">Reset</button>
                            </span>
                        </div>
                    </div>
                </div> 
                <input type="hidden" name="id" class="form-control" id="search-entry-by-id-hidden-field" value="0">
			</div>
			<div id="advancedaccordion">
			<div class="card">
			  <div class="card-header  p-1">
				<a class="card-link accordion-heading" data-toggle="collapse" href="#collapseAdvancedSearch">
					<h5>Advanced Search</h5>
				</a>
			  </div>
			  <div id="collapseAdvancedSearch" class="collapse" data-parent="#advancedaccordion">
				<div class="card-body">
				<!-- collapse whole accordion section -->
					<div id="accordion">
						<div class="card">
						  <div class="card-header  p-1">
							<a class="collapsed card-link accordion-heading" data-toggle="collapse" href="#collapseSearchOptions">
							  <h5>Search type Options</h5>
							</a>
						  </div>
						  <div id="collapseSearchOptions" class="collapse" data-parent="#accordion">
							<div class="card-body">
                                <input type="hidden" name="search_options" class="form-control" value="">
								<div class="form-check-inline">
								  <label class="form-check-label"">
									<input type="radio" class="form-check-input" id="search_type_full" name="search_type" value="full" data-default-checked='checked' checked>Full Search
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label">
									<input type="radio" class="form-check-input" id="search_type_exact" name="search_type" value="exact">Exact Match
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label">
									<input type="radio" class="form-check-input" id="search_type_contains" name="search_type" value="contains">Contains
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label">
									<input type="radio" class="form-check-input" id="search_type_ends"  name="search_type" value="ends">Ends With
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label">
									<input type="radio" class="form-check-input" id="search_type_starts"  name="search_type" value="starts">Starts With
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label">
									<input type="radio" class="form-check-input" id="search_type_by_entry_id"  name="search_type" value="by_entry_id">By Word ID
								  </label>
								</div>
							</div>
						  </div>
						</div>
						<div class="card">
						  <div class="card-header  p-1">
							<a class="collapsed card-link accordion-heading" data-toggle="collapse" href="#collapseFirstLetter">
							<h5>Alphabetical by Secwepemctsin</h5>
						  </a>
						  </div>
						  <div id="collapseFirstLetter" class="collapse" data-parent="#accordion">
							<div class="card-body">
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
							</div>
						  </div>
						</div>
						<div class="card">
						  <div class="card-header  p-1">
							<a class="collapsed card-link accordion-heading" data-toggle="collapse" href="#mediaOptions">
							<h5>Media Options</h5>
						  </a>
						  </div>
						  <div id="mediaOptions" class="collapse" data-parent="#accordion">
							<div class="card-body">
							
								<!-- // 
								// match options for search results
								-->
								<input type="hidden" name="media_option" class="form-control" value="">
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_all">
									<input type="radio" class="form-check-input" id="media_option_all" name="media_option" value="media_option_all" data-default-checked='checked' checked>all
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_has_any">
									<input type="radio" class="form-check-input" id="media_option_has_any" name="media_option" value="media_option_has_any">has media
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_none">
									<input type="radio" class="form-check-input" id="media_option_none" name="media_option" value="media_option_has_no">has no media
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_img">
									<input type="radio" class="form-check-input" id="media_option_img" name="media_option" value="media_option_has_img">has Image
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_no_img">
									<input type="radio" class="form-check-input" id="media_option_no_img" name="media_option" value="media_option_no_img">no Image
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_has_sound">
									<input type="radio" class="form-check-input" id="media_option_has_sound" name="media_option" value="media_option_has_sound">has sound
								  </label>
								</div>
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_no_sound">
									<input type="radio" class="form-check-input" id="media_option_no_sound" name="media_option" value="media_option_no_sound">no sound
								  </label>
								</div>
							</div>
						  </div>
						</div>
						<div class="card">
						  <div class="card-header  p-1">
							<a class="collapsed card-link accordion-heading" data-toggle="collapse" href="#collapsePartOfSpeech">
							  <h5>Part of Speech</h5>
							</a>
						  </div>
						  <div id="collapsePartOfSpeech" class="collapse" data-parent="#accordion">
							<div class="card-body">
								<div class="form-group select">
								
									<label class="control-label" for="search-parts-of-speech-options-radio">Search Part Of Speech</label>
									<label class="control-label" for="search-parts-of-speech-options-radio">Search Part Of Speech</label>
									<select name="search_part_of_speech" class="form-control" id="search-parts-of-speech-options-radio">
										<optgroup><option value="all" data-default-selected='selected'>all</option></optgroup>
										<option value="Adjective">Adjective</option>
										<option value="Adverb">Adverb</option>
										<option value="Noun">Noun</option><option value="Verb">Verb</option>
										<option value="Interjection">Interjection</option>
										<option value="Conjunction">Conjunction</option>
										<option value="Pronouns">Pronouns</option>
										<option value="Interrogative">Interrogative</option>
										<option value="Preposition">Preposition</option>
										<option value="Deictic">Deictic</option>
										<option value="Negative">Negative</option>
									</select>
								</div>
							</div>
						  </div>
						</div>
						<?php
						if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
						{
							?>
							<div class="card">
							  <div class="card-header  p-1">
								<a class="collapsed card-link accordion-heading" data-toggle="collapse" href="#collapseEditor">
								  <h5>Editors</h5>
								</a>
							  </div>
							  <div id="collapseEditor" class="collapse" data-parent="#accordion">
								<div class="card-body">
									<div class="form-group select">
										<label class="control-label" for="search_modified_by">Modified By</label>
										<input type="hidden" name="search_modified_by[_ids]" class="form-control" value="">
										<select name="search_modified_by[_ids][]" multiple="multiple" class="form-control" id="search-modified-by">
											<option value="">(choose one)</option><option value="1" data-default-selected='selected'>admin</option>
											<option value="2">kathy</option>
											<option value="1">admin</option>
											<option value="15">seth</option>
											<option value="30">robyn</option>
										</select>
									</div>
								</div>
							  </div>
							</div>
						
						<div class="card">
						  <div class="card-header  p-1">
							<a class="collapsed card-link accordion-heading" data-toggle="collapse" href="#collapseDateRanges">
							  <h5>Date Ranges</h5>
							</a>
						  </div>
						  <div id="collapseDateRanges" class="collapse" data-parent="#accordion">
							<div class="card-body">
								<div class="row">
									<div class="form-group date inline col-sm-4">
										<label class="control-label" for="search_modified_after">Modified After</label>
																		
										<label class="control-label" for="search_modified_after">Modified After</label>
										<input type="date" name="search_modified_after" class="form-control" value="">
									</div>
									<div class="form-group date inline col-sm-4">
										<label class="control-label" for="search_modified_before">Modified Before</label>
										<label class="control-label" for="search_modified_before">Modified Before</label>
										<input type="date" name="search_modified_before" class="form-control" value="">
									</div>
								</div><!-- 1st row of dates -->
								<div class="row">
									<div class="form-group date inline col-sm-4">
										<label class="control-label" for="search_created_after">Created After</label>
										<label class="control-label" for="search_created_after">Created After</label>
										<input type="date" name="search_created_after" class="form-control" value="">
									</div>
									<div class="form-group date inline col-sm-4">
										<label class="control-label" for="search_created_before">Created Before</label> 
										<label class="control-label" for="search_created_before">Created Before</label>
										<input type="date" name="search_created_before" class="form-control" value="">
									</div>
								</div><!-- second row of dates -->
							</div>
						  </div> <!-- accordion dates -->
						</div><!-- card dates -->
						<?php
						}
						?>
					  </div> <!-- id=accordion -->
					<!-- //
					// additional submit button for bottom of advanced form
					// -->
					<input type='submit'>
					</form>
					</div>
						
				</div>
			  </div>
			</div>
		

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

$('#autoOnOffButton').click(function() {
    var destroy = $(this).text() === 'enable auto'; 
    $(this).text(destroy ? 'enable keypad' : 'enable auto'); 
    $('.inputpad').keypad(destroy ? 'destroy' : {
				showOn: 'button', 
				//buttonImageOnly: true,
    			buttonImage: '/img/keyboard.svg',
    			keypadOnly: false,
    			separator: '|',
			   layout: ['á|é|g̓|g̓w|í|' + $.keypad.CLOSE, 'k̓|l̓|ll|m̓|n̓|ó|p̓', 'q̓|r̓|s̓|ts̓|t̓', 'ú|w̓|y̓|7|'+ $.keypad.SHIFT ], 
				prompt: 'click one to Add these letters'} ); 
    $('.inputpad').typeahead(destroy ? {
		onSelect: function(item) {
			console.log(item);
			// submit search 
			selectAutoItem(item);
		},
		ajax: {
			url: '/language-dictionary/lexical-entries/add-auto-complete',
			timeout: 500,
			triggerLength: 1,
			method: 'get',
			preDispatch: function (query) {
				$('#qsearchLoadingId').show(31);
				var langid = $('#search_language_select').val();
				return {
					term: encodeURI( query ),
					language: langid
				}
			},
			preProcess: function (data) {
				$('#qsearchLoadingId').hide();
				return data;
			}
		}
	} : 'destroy'); 
});

	$('#search-has-comments').change(function() {
		var enable = $(this).val() === '1'; 
		if (enable) {
			$('#comment-date-div-id').show(); 
		} else {
			$('#comment-date-div-id').hide();
		} 
	});
	$('.inputpad').focus(function() {
		var enable = $('#search_language_select').val() === '1'; 
		$('button.keypad-trigger').keypad(enable ? 'show' : 'hide'); 
	});
 
$('#removeKeypad').click(function() {
    var destroy = $(this).text() === 'Remove'; 
    $(this).text(destroy ? 'Re-attach' : 'Remove'); 
    $('.inputpad').keypad(destroy ? 'destroy' : {}); 
});
	function selectAutoItem(item)
	{
		var itemid = item.value;
		$('#search_type_by_entry_id').prop('checked', true);
		$('#search-entry-by-id-hidden-field').val(itemid);
		$("#qsearchform").trigger("submit");  
		return true;
	}
	$( document ).ready(function() {
	
	<?php
		$url = SITE_URL."usermgmt/Autocomplete/fetch/LanguageDictionary.LexicalEntries/name";
	?>
	$('#qsearchLoadingId').hide()
	/** /
	$('#qsearch').typeahead({
		onSelect: function(item) {
			console.log(item);
			// submit search 
			selectAutoItem(item);
		},
		ajax: {
			url: '/language-dictionary/lexical-entries/add-auto-complete',
			timeout: 500,
			triggerLength: 1,
			method: 'get',
			preDispatch: function (query) {
				$('#qsearchLoadingId').show(31);
				return {
					term: query
				}
			},
			preProcess: function (data) {
				$('#qsearchLoadingId').hide();
				return data;
			}
		}
	});
	/**/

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

