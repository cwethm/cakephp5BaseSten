<?php
	/**
	/*	search form for searching lexical entries in a dictionary
	/*	
	/**/ 
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>
<?php 
	$addToUrl = '';
	$urlParams = [];
	$passedData = [];
	if(!empty($finderoptions) ) {
		if(!EMPTY($finderoptions))
		{
			$passedData = $finderoptions;
		} 
		$concat = '';
		$addToUrl .= 'pageParams=1';
		$urlParams['pageParams'] = 1;
		$concat = '&';
		foreach($passedData as $k=>$v) {
			if(strtolower($k) != 'page' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bsort%5D' && strtolower($k) != '_method') {
				if(is_array($v)) {
					/** /
					foreach($v as $k1=>$v1) {
						$urlParams[$k.'.'.$k1] = $v1;
						$addToUrl .= $concat.$k.'['.$k1.']='.$v1; 
						$concat = '&';
					}
					/**/
				} else {
					if(!EMPTY($v))
					{
						$urlParams[$k] = $v;
						$addToUrl .= $concat.$k.'='.$v; 
						$concat = '&';
					}
				}
			}
		}
			$firstConcatChar = substr($addToUrl, 0, 1);  // returns first character for get Data to make sure it's a ?
		/**/
		if($firstConcatChar!='?' && strlen($addToUrl) > 0 )
		{
			if($firstConcatChar=='&')
			{
				$addToUrl = preg_replace('/^&/', '?', $addToUrl);
			}
			else
			{
				$addToUrl = '?'.$addToUrl;
			}
		}
		/**/
	}
?>
 	<div class="row">
		<div class="d-none d-lg-block col-lg-2 columns"></div>
		<div class="col-sm-12 col-md-6 col-lg-4 columns">
			<div class="ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" style="margin:9px;"> 
				<div class="ui-widget-header ui-helper-clearfix ui-corner-all" style="padding:7px;"><?= __('All Words') ?></div>
				<p>
					<ul class='wordlistlinks' style="list-style-type: none;padding:7px;">
						<?php
							echo "<li class='ui-state-default sortlink' style='padding:7px;'>".$this->Paginator->sort('LexicalEntries.name', __('Alphabetical by '.$ldSettings[0]->name), [ 'model' => 'LanguageDictionary.LexicalEntries'])."</li>";   
							echo "<li class='ui-state-default sortlink' style='padding:7px;'>".$this->Paginator->sort('LexicalEntries.translated',__('Alphabetical by '.$ldSettings[1]->name), [ 'model' => 'LanguageDictionary.LexicalEntries'])."</li>";     
							echo "<li class='ui-state-default' style='padding:7px;'>".$this->Html->link( h("only words with picture/audio") ,  "/language-dictionary/lexical-entries/index", ['class'=>'mediaonly'])."</li>";  
						?>
					</ul>
				</p>
			</div>
		</div>
		<div class="col-sm-12 col-md-6 col-lg-4 columns">
			<?php
				echo $this->Card->create( $ldSettings[0]->name.' Word Lists'); 
			?> 
				<div class="ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" style="margin:0 9px;"> 
					<div class="ui-widget-header ui-helper-clearfix ui-corner-all" style="padding:7px;"><?= __( $ldSettings[0]->name.' Word Starts With... ') ?></div>
					<?= $this->cell('LanguageDictionary.LetterList') ?>
				</div>
				
			<?php
				echo $this->Card->end(); 
			?> 
		</div>
		<div class="d-none d-lg-block col-lg-2 columns"></div>
	<script> 
	$(document).ready(function() {
		$('.wordlistlinks>li>a.mediaonly').click( function( event ) {
			event.preventDefault(); 
			$("#media_option_has_any[value=media_option_has_any]").prop('checked', true);
			$('#homeqsearchform').trigger('submit');
		});
		$('.sortlink a').click( function( event ) {
			event.preventDefault();
			var sortHref = $(this).attr('href');
			console.log(sortHref);
		    var thisAction = $('#homeqsearchform').attr('action');
		    $('#homeqsearchform').attr('action', thisAction+sortHref);
			$('#homeqsearchform').trigger('submit');
		});
	});
	</script> 
	</div> 
