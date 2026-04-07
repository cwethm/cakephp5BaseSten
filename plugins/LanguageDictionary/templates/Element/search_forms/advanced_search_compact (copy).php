<?php
	/**
	/*	search form for searching lexical entries in a dictionary
	/*	
	/**/ 
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>

<div class="m-0">
<form name="qsearchform" id="qsearchform" action="/language-dictionary/lexical-entries/index" method="POST">
<div class="container-flex p-0 mb-0">
    <div class="row">
        <div class="col-12">
            <div class="form-group text m-0 p-0">
                <div class="input-group m-0 p-0">
        			<div class="input-group-prepend">
        			     <div class="btn-group">
            				<button type="button" class="btn btn-default btn-outline-secondary btn-diacritic" data-mark='́ '>
            				    <img alt='acute' src="https://sten-01-test.hellocrow.space/img/acute-comb-char.svg">
            				</button>
            				<button type="button" class="btn btn-default btn-outline-secondary btn-diacritic" data-mark='̀ '>
            				    <img alt='acute' src="https://sten-01-test.hellocrow.space/img/grave-comb-char.svg">
            				</button>
            				<button type="button" class="btn btn-default btn-outline-secondary btn-diacritic" data-mark='̓ '>
            				    <img alt='acute' src="https://sten-01-test.hellocrow.space/img/apo-top-comb-char.svg">
            				</button>
            			</div>
        			</div>
                    <input type="text" name="search_q" class="form-control inputpad" id="qsearch" autocomplete="off">
                    <span class="input-group-addon">
                        <span id="qsearchLoadingId" class="searchLoadingImage" style="display: none;">
                            <img src="/usermgmt/img/loading-circle.gif" alt="">
                        </span>
                        <button type="submit" class="ui-state-default btn btn-default">
                            <i class="fa fa-search"></i>
                        </button>
                        <button class="ui-state-default btn btn-default" id="autoOnOffButton">
                            enable auto
                        </button>
                        <button type="reset" action="index" class="qresetclear ui-state-default btn btn-default">Reset</button>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="row input-group">
	    <div class="btn-group col-md-12 col-lg-5 m-0 small">
			<button type="button" class="btn btn-default btn-outline-secondary btn-langid ui-state-active" data-langid="1">S<span class="d-none d-md-inline">ecw</span> <i class="fa fa-arrow-right"></i> E<span class="d-none d-md-inline">ng</span></button>
			<button type="button" class="btn btn-default btn-outline-secondary btn-langid" data-langid="2">E<span class="d-none d-md-inline">ng</span><i class="fa fa-arrow-right"></i> S<span class="d-none d-md-inline">hs</span></button>
			<button type="button" class="btn btn-default btn-outline-secondary btn-advanced" id="advanced-slide">advanced</button>
		</div>
		<div class="card col-md-7 col-sm-12 p-0 m-0" id="advanced-card">
		    <div class="row p-0 m-0">
        		<div class="col col-md-4 m-0 p-0">
                    <select name="language_id" class="form-control m-0" placeholder="language select" id="search_language_select">
                        <option data-default='selected' value="1">Secwepemc</option>
                        <option value="2">English</option>
                        <option value="3">both</option>
                    </select>
        		</div>
        		<div class="col col-md-2 m-0 p-0">
                    <select name="search_type" class="form-control" id="search_type_select" placeholder="search type">
						<option id="search_type_full"value="full" data-default-checked='checked' checked>Full Search</option>
						<option id="search_type_exact"value="exact">Exact Match</option>
						<option id="search_type_contains"value="contains">Contains</option>
						<option id="search_type_ends" value="ends">Ends With</option>
						<option id="search_type_starts" value="starts">Starts With</option>
						<option id="search_type_by_entry_id" value="by_entry_id">By Word ID</option>
                    </select>
        		</div>
        		<div class="col col-md-2 m-0 p-0">
                    <select name="media_option"  class="form-control" placeholder="media options" id="search_media_options">
						<option id="media_option_all" value="media_option_all" data-default-checked='checked' checked>all</option>
						<option id="media_option_has_any" value="media_option_has_any">has media</option>
						<option id="media_option_none" value="media_option_has_no">has no media</option>
						<option id="media_option_img" value="media_option_has_img">has Image</option>
						<option id="media_option_no_img" value="media_option_no_img">no Image</option>
						<option id="media_option_has_sound" value="media_option_has_sound">has sound</option>
						<option id="media_option_no_sound" value="media_option_no_sound">no sound</option>
                    </select>
        		</div>
        		<div class="col col-md-4 m-0 p-0">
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
	</div>
</div>
<!-- //
	// basic search box with submit button
	// language selection, and reset button
	// -->
<?php
if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
{
	?>
	<div id="advancedaccordion" class="m-0 p-0 mb-2">
		<div class="card">
		  <div class="card-header p-1">
			<a class="card-link accordion-heading" data-toggle="collapse" href="#collapseAdvancedSearch">
				<h5>Admin Search Features</h5>
			</a>
		  </div>
		  <div id="collapseAdvancedSearch" class="collapse" data-parent="#advancedaccordion">
			<div class="card-body">
			<!-- collapse whole accordion section -->
				<div id="accordion">
		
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
				  </div> <!-- id=accordion -->
				<!-- //
				// additional submit button for bottom of advanced form
				// -->
				<input type='submit'>
				</form>
				</div>					
			</div>
<?php
}
?>

	<script>
	$('#search-has-comments').change(function() {
		var enable = $(this).val() === '1'; 
		if (enable) {
			$('#comment-date-div-id').show(); 
		} else {
			$('#comment-date-div-id').hide();
		} 
	});
	$( document ).ready(function() {
	<?php
		$url = SITE_URL."usermgmt/Autocomplete/fetch/LanguageDictionary.LexicalEntries/name";
	?>
	$('#qsearchLoadingId').hide()
      });
	</script>
</div>
</div>

