<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $lexicalEntries
 */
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
		//$urlParams['pageParams'] = 1;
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
	/**/ 
	$finderoptions['deleted_view'] = 'onlyTrashed'; 
?>
<div class='container-flex'>
	<div class="row"> 
		<div class="col-lg-9 col-12 columns">
	        <div class="row"> 
			    <h3 class="col-12"><?= __('Lexical Entries') ?></h3>
		    </div>
	        <div class="row"> 
			    <div class="search col-12"> 
	            <?php
		            echo $this->element('search_forms/advanced_search_compact_trashed');
	            ?>
		        </div>
			    
	        <div class="row"> 
			    <div class="related col-12" id="pagination-container"> 
					    <?php echo $this->Element('data_table_general', ['trashed'=>'only-trashed']); ?>
			    </div> 
		    </div>
		</div>
		<nav class="col-lg-3 col-12 columns" id="actions-sidebar">
			<ul class="side-nav" style='list-style-type: none;padding:7px;'>
				<li class="heading"><?= __('Actions') ?></li>
				<li class='ui-state-default' style='padding:7px;'><?= $this->Html->link(__('List Lexical Entries'), ['action' => 'index']) ?></li>
				<li class='ui-state-default' style='padding:7px;'><?= $this->Html->link(__('New Lexical Entry'), ['action' => 'add']) ?></li>
				<li class='ui-state-default' style='padding:7px;'><?= $this->Html->link(__('List Languages'), ['controller' => 'Languages', 'action' => 'index']) ?></li>
				<li class='ui-state-default' style='padding:7px;'><?= $this->Html->link(__('New Language'), ['controller' => 'Languages', 'action' => 'add']) ?></li>
				<li class='ui-state-default' style='padding:7px;'><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
				<li class='ui-state-default' style='padding:7px;'><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
			</ul>
		</nav> 
	</div>
</div>

<script>  
    $('#loading').hide(); 
	$(document).ready(function() {
		window.history.replaceState({}, document.title, "<?php echo $here; ?>" );
		$('.letterlist>li>a').click( function( event ) {
			event.preventDefault();
			$("#search-options-starts_with").prop('checked', true);
			$("#advanced_search_options_radio").val('starts_with');
			$("#qsearch").val($(this).data('starts'));
			$("#search_language_select").val($(this).data('language'));
			var fdata = $('#qsearchform').serialize(); 
			$(".letterlist li").removeClass('active');
			$(this).closest("li").addClass('active');
			
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
			var thisurl =  thisHref+'<?php if(!EMPTY($addToUrl)){echo rawurldecode("&".$addToUrl); } ?>';
					$.ajax({
							type: 'get',
							url: thisurl,
							//data: {'language_id':lang,'q':starts,'search_options':'starts_with'}, 
							data: fdata,
							beforeSend: function(xhr) {
								xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
								$('#pagination-container').html('<divstyle="width:100%;padding:150px;"><h2 class="ui-widget-header ui-state-alert" style="text-align:center;margin-left:auto;margin-right:auto;">loading words</h2><img src="/img/loader_bar.gif" alt="loading" style="display:block;margin-left:auto;margin-right:auto;width:30%;"></div>');
							},
							success: function(response) {
								if (response.error) {
									alert(response.error);
									console.log(response.error);
								} 
								if(response.content)
								{
									$('#pagination-container').html(response.content);
								}
								else
								{
									console.log(response);
									$('#pagination-container').html(response);
								}
							},
							error: function(e) {
								alert("An error occurred: " + e.responseText.message);
								console.log(e);
							},
							complete: function(retstring){
								$("#pagination-container").show(200); 
							} 
						});

					return false;
		});
		$('.wordlistlinks li a').click( function (event) {
			event.preventDefault();
			var media = $(this).data('media-options');
			if($(this).data('media-options')=='mediaonly')
			{
				$("#media-options-mediaonly").prop('checked', true);
			}
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
			var thisurl =  thisHref+'<?php if(!EMPTY($addToUrl)){echo rawurldecode($addToUrl."&"); } else{ echo "?";} ?>media_options='+media;
			//  if( 1 )  
			window.location.href = thisurl; 
		});
		
		
  $('#pagination-container').on('click', ".btn-delete[data-target='delete']", function(event) {
		event.preventDefault(); 
			var thistr = $(this).closest('tr');
			var showtrashed = $(this).data('deleted-view');
			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
			{
				if(deleteEntry(this)==1 && showtrashed==0)
				{
					$(thistr).remove();
				}
			}
			else
			{
				return false;
			}
		});
  $('#pagination-container').on('click', ".btn-restore[data-target='restore']", function(event) {
		event.preventDefault(); 
			var thistr = $(this).closest('tr');
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			} 
				$.ajax({
						type: 'get', 
						url: thisHref+'/', 
						success: function(response) {
							if (response.error) {
								alert(response.error);
								console.log(response.error);
							} 
							if(response.content)
							{
								$(thistr).hide(97); 
							}
							else
							{
								//console.log(response);
								$(thistr).html(response);
							}
							$(thistr).remove();
						},
						error: function(e) {
							alert("An error occurred: " + e.responseText.message);
							console.log(e);
						}
					});
		});
		
	});
</script> 
