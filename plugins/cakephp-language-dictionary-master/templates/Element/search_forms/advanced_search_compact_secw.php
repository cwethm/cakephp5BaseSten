<div class="m-0">
<form name="qsearchform" id="qsearchform" action="/language-dictionary/lexical-entries/index" method="POST" onclick="">
<div class="container-flex p-0 mb-0">
    <div class="row">
        <div class="col-12">
            <div class="form-group text m-0 p-0">
                <div class="input-group m-0 p-0">
        			<div class="input-group-prepend">
        			     <div class="btn-group" title="click to add accent" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-content="insert combining accent on last letter">
        			        <a href="#" class="btn btn-default btn-outline-dark bg-info text-dark" title="diacritic accents" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-content="press ctrl+alt then ;, ', or ` for accents or use these buttons">?</a>
            				<button type="button" class="btn btn-default btn-outline-secondary btn-diacritic" data-mark='́ ' >
            				    <img alt='acute' src="/img/acute-comb-char.svg">
            				</button>
            				<button type="button" class="btn btn-default btn-outline-secondary btn-diacritic" data-mark='̀ '>
            				    <img alt='acute' src="/img/grave-comb-char.svg">
            				</button>
            				<button type="button" class="btn btn-default btn-outline-secondary btn-diacritic" data-mark='̓ '>
            				    <img alt='acute' src="/img/apo-top-comb-char.svg">
            				</button>
            			</div>
        			</div>
                    <input type="text" name="search_q" data-langid='1' class="search_q form-control inputpad" id="qsearch" autocomplete="off" value="<?php if(!EMPTY($filterParams['search_q'] )) { echo $filterParams['search_q']; } ?>" >
                    <span class="input-group-addon">
                        <span id="qsearchLoadingId" class="searchLoadingImage" style="display: none;">
                            <img src="/usermgmt/img/loading-circle.gif" alt="">
                        </span>
                        <button type="submit" class="btn btn-default btn-outline-secondary">
                            <i class="fa fa-search"></i>
                        </button>
                        <button class="btn btn-default btn-outline-secondary" id="autoOnOffButton">enable auto</button>
                        <button type="reset" action="index" class="qresetclear btn btn-default btn-outline-secondary">Reset</button>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="row input-group">
	    <div class="btn-group sten-ui-component-control col-md-12 col-lg-5 m-0 small" <?php if(!EMPTY($filterParams['search_q'] )) { echo " data-queried='1'"; } ?>>
            <button type="button" class="btn btn-default btn-outline-secondary btn-langid<?php if(!EMPTY($filterParams['language_id'] )&&$filterParams['language_id']==1) { echo " active"; } ?>"  data-langid="1" >S<span class="d-none d-md-inline">ecw</span> <i class="fa fa-arrow-right"></i>E<span class="d-none d-md-inline">ng</span></button>
			<button type="button" class="btn btn-default btn-outline-secondary btn-langid<?php if(!EMPTY($filterParams['language_id'] )&&$filterParams['language_id']==2) { echo " active"; } ?>" data-bs-toggle="btn-primary" data-langid="2" >E<span class="d-none d-md-inline">ng</span><i class="fa fa-arrow-right"></i> S<span class="d-none d-md-inline">ecw</span></button>
            <!-- -->
            <button type="button" class="btn btn-default btn-outline-secondary btn-langid<?php if(!EMPTY($filterParams['language_id'] )&&$filterParams['language_id']==3) { echo " active"; } ?>" data-bs-toggle="btn-primary" data-langid="3" >A<span class="d-none d-md-inline">ny</span></button>
            <!-- -->
            <button type="button" class="btn btn-default btn-outline-secondary btn-advanced" id="advanced-slide" data-bs-toggle="collapse" data-bs-target="#advanced-card">advanced→
            </button>
		</div>
		<div class="card col-md-7 col-sm-12 p-0 m-0 collapse" id="advanced-card">
            <input type="hidden" name="id" class="form-control" id="search-entry-by-id-hidden-field" value="0">
		    <div class="row p-0 m-0">
        		<div class="col col-md-4 m-0 p-0 sten-ui-component-control"<?php if(!EMPTY($filterParams['search_q'] )) { echo " data-queried='1'"; } ?>>
                    <select name="language_id" class="form-control m-0" placeholder="language select" id="search_language_select" >
                        <option data-default='selected' value="1" <?php if(!EMPTY($filterParams['language_id'] )&&$filterParams['language_id']==1) { echo " selected"; } ?>>Secwepemc </option>
                        <option value="2" <?php if(!EMPTY($filterParams['language_id'] )&&$filterParams['language_id']==2) { echo " selected"; } ?>>English</option>
                        <option value="3" <?php if(!EMPTY($filterParams['language_id'] )&&$filterParams['language_id']==3) { echo " selected"; } ?>>both</option>
                    </select>
        		</div>
        		<div class="col col-md-2 m-0 p-0">
                    <select name="search_type" class="form-control" id="search_type_select" placeholder="search type">
						<option id="search_type_full"  value="full" <?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="full") { echo " selected"; } ?>>Full Search</option>
						<option id="search_type_exact" value="exact" <?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="exact") { echo " selected"; } ?>>Exact Match</option>
						<option id="search_type_contains" value="contains"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="contains") { echo " selected"; } ?>>Contains</option>
						<option id="search_type_ends" value="ends"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="ends") { echo " selected"; } ?>>Ends With</option>
						<option id="search_type_starts" value="starts"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="starts") { echo " selected"; } ?>>Starts With</option>
						<option id="search_type_by_entry_id" value="by_entry_id"<?php if(!EMPTY($filterParams['search_type'] )&&$filterParams['search_type']=="by_entry_id") { echo " selected"; } ?> >By Word ID</option>
                    </select>
        		</div>
        		<div class="col col-md-2 m-0 p-0">
                    <select name="media_option"  class="form-control" placeholder="media options" id="search_media_options">
						<option id="media_option_all" value="all" data-default='selected'<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="all") { echo " selected"; } ?>>all</option>
						<option id="media_option_has_any" value="has_any"<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="media_option_has_any") { echo " selected"; } ?>>has media</option>
						<option id="media_option_none" value="has_none"<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="media_option_has_none") { echo " selected"; } ?>>has no media</option>
						<option id="media_option_img" value="has_img"<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="media_option_has_img") { echo " selected"; } ?>>has Image</option>
						<option id="media_option_no_img" value="no_img"<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="media_option_no_img") { echo " selected"; } ?>>no Image</option>
						<option id="media_option_has_sound" value="has_sound"<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="media_option_has_sound") { echo " selected"; } ?>>has sound</option>
						<option id="media_option_no_sound" value="no_sound"<?php if(!EMPTY($filterParams['media_option'] )&&$filterParams['media_option']=="media_option_no_sound") { echo " selected"; } ?>>no sound</option>
                    </select>
        		</div>
        		<div class="col col-md-4 m-0 p-0">
								<select name="search_part_of_speech" class="form-control" id="search-parts-of-speech-options">
									<optgroup><option value="all" data-default='selected'<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="all") { echo " selected"; } ?>>all</option></optgroup>
									<option value="Adjective"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Adjective") { echo " selected"; } ?>>Adjective</option>
									<option value="Adverb"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Adverb") { echo " selected"; } ?>>Adverb</option>
									<option value="Noun"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Noun") { echo " selected"; } ?>>Noun</option><option value="Verb">Verb</option>
									<option value="Interjection"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Interjection") { echo " selected"; } ?>>Interjection</option>
									<option value="Conjunction"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Conjunction") { echo " selected"; } ?>>Conjunction</option>
									<option value="Pronouns"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Pronouns") { echo " selected"; } ?>>Pronouns</option>
									<option value="Interrogative"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Interrogative") { echo " selected"; } ?>>Interrogative</option>
									<option value="Preposition"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Preposition") { echo " selected"; } ?>>Preposition</option>
									<option value="Deictic"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Deictic") { echo " selected"; } ?>>Deictic</option>
									<option value="Negative"<?php if(!EMPTY($filterParams['search_part_of_speech'] )&&$filterParams['search_part_of_speech']=="Negative") { echo " selected"; } ?>>Negative</option>
								</select>
							</div>
                </div>
            </div>
        </div>
     <div id="adminOnlySearch" class="pb-3">
        <div class="card accordion">
            <div class="card-header accordion-header row">
              <a class="accordion-button  collapsed btn m-0 p-0 col-12" data-bs-toggle="collapse" href="#adminonlyaccordion">
                <h6 class="m-0 p-0 text-start">Admin Search<span class=""></h6>
              </a>
            </div>
            <div id="adminonlyaccordion" class="collapse" data-bs-parent="#adminOnlySearch">
              <div class="card-body accordion">
                     <div class="row">
                        <div class="col">
                            <div id="adminsearchaccordion">
                                <div class="card">
                                    <div class="card-header accordion-header row">
                                      <a class="accordion-button collapsed btn m-0 p-0 col-12" data-bs-toggle="collapse" href="#editorSearchDiv">
                                        <h6 class="m-0 p-0 text-start">Editors</h6>
                                      </a>
                                    </div>
                                    <div id="editorSearchDiv" class="collapse" data-bs-parent="#adminsearchaccordion">
                                      <div class="card-body m-1 p-1">
<!--                 							<div class="form-group select">
                								<label class="control-label" for="search_modified_by">Modified By</label>
                								<input type="hidden" name="search_modified_by[_ids]" class="form-control" value="">
                								<select name="search_modified_by[_ids][]" multiple="multiple" class="form-control" id="search-modified-by">
                									<option value="">(choose one)</option><option value="1" data-default-selected='selected'>admin</option>
                									<option value="2">kathy</option>
                									<option value="1">admin</option>
                									<option value="15">seth</option>
                									<option value="30">robyn</option>
                								</select>
                							</div> -->
                                                <?php echo $this->Form-> select('search_modified_by', $users, ['multiple'=>true, 'empty' => '(choose one)']); 
                                                ?>
                						</div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header accordion-header row">
                                      <a class="accordion-button collapsed btn m-0 p-0 col-12" data-bs-toggle="collapse" href="#dateSearchDiv">
                                        <h6 class="m-0 p-0 text-start">Date Ranges</h6>
                                      </a>
                                    </div>
                                    <div id="dateSearchDiv" class="collapse" data-bs-parent="#adminsearchaccordion">
                                      <div class="card-body m-1 p-1">
                						<div class="row">
                							<div class="form-group date inline col-sm-6">
                																
                								<label class="control-label" for="search_modified_after">Modified After</label>
                								<input type="date" name="search_modified_after" class="form-control" value="">
                							</div>
                							<div class="form-group date inline col-sm-6">
                								<label class="control-label" for="search_modified_before">Modified Before</label>
                								<input type="date" name="search_modified_before" class="form-control" value="">
                							</div>
                						</div><!-- 1st row of dates -->
                						<div class="row">
                							<div class="form-group date inline col-sm-6">
                								<label class="control-label" for="search_created_after">Created After</label>
                								<input type="date" name="search_created_after" class="form-control" value="">
                							</div>
                							<div class="form-group date inline col-sm-6">
                								<label class="control-label" for="search_created_before">Created Before</label>
                								<input type="date" name="search_created_before" class="form-control" value="">
                							</div>
                						</div><!-- second row of dates -->                          </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>
            </div>
        </div>
    </div>
</div>
<?php
  echo $this->Form->hidden(
    'limit',
    ['class'=>'d-none', 'default'=>20, 'id'=>'qsearch-form-limit']
  );
?>
		</form>

</div>
<script>
$(document).ready(function() {
    
//var control = $select[0].selectize;
    $('#pagination-container').on('submit', '.ajaxsubmitform', function(e) {
        e.preventDefault();
        var form = $(this);
        var addtable = form.data('add-table');
        var savediv = form.data('save-div');
        var formData = form.serialize();
        var finderarr = <?php echo json_encode($filterParams); ?>;
        for (var i = 0; i < finderarr.length; i++) {
          formData.append('finderarr[]', finderarr[i]);
}
        var checker = [];
        for (var i = 0; i < formData.length; i++) {
          checker.append('formData[]', formData[i]);
        }
        console.log(checker);
        // send form with ajax
        $.ajax({
            type: "post",
            url: form.attr('action'),
            datatype: 'html',
            data: formData,
            beforeSend: function(xhr) {
                xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                //$('#pagination-container').hide(53);
                $("#loading").show(42);  
            },
            error: function( xhr )
            {
                $(savediv).html('<div style="color:red;">x'+xhr.msg+'</div>');
            },
            success: function( data )
            {
                $(savediv).html('<div style="color:green;">saved</div>');
                $(addtable+' tbody').prepend(data);
            },
            complete: function()
            {
                $('.row-multi-selector').hide(13); 
                $("#loading").hide(200);  
                form.trigger("reset");
            }
        });
    });      
    $('#autoOnOffButton').click(function(e) {
        e.preventDefault();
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
                contentType: 'application/x-www-form-urlencoded; charset=utf8mb4_unicode_520_ci;',
                preDispatch: function (query) {
                    console.log(decodeURI(query));
                    $('#qsearchLoadingId').show(31);
                    var langid = $('#search_language_select').val();
                    return {
                        term: query, //encode,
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
    $(document).on("click", ".btn-diacritic", function(){
        var thisbtn = $(this);
//        var qstr = $("#qsearch").val();
        var diactritic_mark = thisbtn.data('mark').replace(/\s+/g, '');
//        $("#qsearch").val(qstr+diactritic_mark);
//        $("#qsearch").focus();
        insertAtCaret('qsearch', diactritic_mark);
    });
});
</script>
