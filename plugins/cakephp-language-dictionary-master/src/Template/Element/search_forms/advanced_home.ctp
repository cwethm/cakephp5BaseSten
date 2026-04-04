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
			<form name="qsearchform" id="homeqsearchform" action="/language-dictionary/lexical-entries/index" method="POST" onclick="">

			<div class="input-group m-0 p-0">
                <div id="q-search-field-div" class="col col-sm-12 m-0 p-0">
                    <div class="form-group text m-0 p-0">
                        <div class="input-group m-0 p-0">
                            <span class="input-group-addon">
                                <select name="language_id" class="form-control" id="search_language_select" onchange="disunrescrivener(this, 'lid_sel')">
                                    <option data-default='selected' value="1"><?= $ldSettings[0]->name; ?></option>
                                    <option value="2"><?= $ldSettings[1]->name; ?></option>
                                    <option value="3">both</option>
                                </select>
                            </span>
                            <input type="text" name="search_q" data-langid='1' class="search_q form-control inputpad" id="qsearch" autocomplete="off" onkeyup="console.log('keyup');">
                            <span class="input-group-addon">
                                <span id="qsearchLoadingId" class="searchLoadingImage" style="display: none;">
                                <?= $this->Html->image('usermgmt/img/loading-circle.gif', ['alt' => 'loading']) ?>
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
			<div id="advancedaccordion" class="d-none">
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

                    <select name="search_type" class="form-control" id="search_type_select" placeholder="search type" onchange="disunrescrivener(this, 'searchtype')">
						<option id="search_type_full"  value="full" data-default='selected'  <?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="full") { echo " selected"; } ?>>Full Search</option>
						<option id="search_type_exact" value="exact" <?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="exact") { echo " selected"; } ?>>Exact Match</option>
						<option id="search_type_contains" value="contains"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="contains") { echo " selected"; } ?>>Contains</option>
						<option id="search_type_ends" value="ends"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="ends") { echo " selected"; } ?>>Ends With</option>
						<option id="search_type_starts" value="starts"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="starts") { echo " selected"; } ?>>Starts With</option>
						<option id="search_type_by_entry_id" value="by_entry_id"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="by_entry_id") { echo " selected"; } ?> >By Word ID</option>
                    </select>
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
								  
								<div class="form-check-inline">
								  <label class="form-check-label" for="media_option_all">
									<input type="radio" class="form-check-input" id="media_option_all" name="media_option" value="media_option_all" checked>all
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
										<optgroup><option value="all">all</option></optgroup>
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
										<option value="">(choose one)</option><option value="1">admin</option>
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
$('#autoOnOffButton').click(function() {
    var destroy = $(this).text() === 'enable auto'; 
    $(this).text(destroy ? 'disable auto' : 'enable auto');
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
					term: query,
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
			var fdata = $('#homeqsearchform').serialize();
			
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
			$('#homeqsearchform').trigger('submit');
		});
		 
	$('.qresetclear').click( function(e){
		e.preventDefault();
		$(this).closest('Form').trigger("reset");         
			$("#startswithsearch").val(0);
			$("#media_search_options_radio").val(0);
			//$(this).closest('Form').find("input[type=text], textarea").val("");
   	  		var form = $("#homeqsearchform");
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
		$("#homeqsearchform").trigger("submit");  
				return false;
	});
      });
	</script>
</div>
