<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $dictionary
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
	<?php
		echo $this->element('search_forms/advanced_search');
	?>
<div class='row'>
	<div class="dictionaries view col-lg-9 col-12 columns content">
		<h3><?= h($dictionary->name) ?></h3>
		<div class="related" id="pagination-container"> 
				<?php echo $this->Element('word_list'); ?>
		</div>
	</div>
	
	<nav class="col-lg-3 col-12 columns" id="actions-sidebar">	
	<?php
		echo $this->Panel->startGroup(['collapsible' => false]);
		echo $this->Panel->create('Secwepemc Word Lists'); 
			?> 
				<div class="ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" style="margin:0 9px;"> 
					<div class="ui-widget-header ui-helper-clearfix ui-corner-all" style="padding:7px;"><?= __('Secwepemc Word Starts With... ') ?></div>
					<ul class="letterlist">
						<?php		
							if(EMPTY($alphabet))
							{		
								$alphabet = ['a', 'c', 'e', 'g', 'g̓', 'h', 'i', 'k', 'k̕', 'l', 'l̓', 'll', 'm', 'm̓', 'n', 'n̓', 'o', 'p', 'p̓', 'q', 'q̓', 'r', 'r̓', 's', 't', 'ts', 't̓', 't̓s', 'u', 'w', 'w̓', 'x', 'y', 'y̓', '7'];
							}
							if(!EMPTY($alphabet))
							{
								foreach($alphabet as $letter)
								{
									echo "<li>".$this->Html->link( h($letter) , [ 'plugin' => 'LanguageDictionary', 'controller' => 'Dictionaries', 'action' => 'view', 3], ['data-language' => 1, 'data-starts' => $letter])."</li>"; 
								}
							}
						?>
					</ul>
				</div>
				<div class="ui-widget ui-widget-content ui-helper-clearfix ui-corner-all" style="margin:9px;"> 
					<div class="ui-widget-header ui-helper-clearfix ui-corner-all" style="padding:7px;"><?= __('All Words') ?></div>
					<p>
						<ul class='wordlistlinks' style="list-style-type: none;padding:7px;">
							<?php
								echo "<li class='ui-state-default' style='padding:7px;'>".$this->Paginator->sort('LexicalEntries.name', __('Alphabetical by Secwepemctsin'))."</li>";   
								echo "<li class='ui-state-default' style='padding:7px;'>".$this->Paginator->sort('LexicalEntries.translated', __('Alphabetical by English'))."</li>";  
								echo "<li class='ui-state-default' style='padding:7px;'>".$this->Html->link( h("only words with picture/audio") ,  "/language-dictionary/dictionaries/view/3", ['data-language' => 1, 'data-media-options' => 'mediaonly' ])."</li>";  
							?>
						</ul>
					</p>
				</div>
			<?php  
		echo $this->Panel->create('Dictionary Info'); // You don't need to close the previous panel! 
		?>
			<table class="vertical-table"> 
				<tr>
					<th scope="row"><?= __('Name') ?></th>
					<td><?= h($dictionary->name) ?></td>
				</tr>
				<?php 
				/** /<tr>
					<th scope="row"><?= __('Id') ?></th>
					<td><?= $this->Number->format($dictionary->id) ?></td>
				</tr>
				/**/
				?>
			</table>
			<div class="row">
				<h4><?= __('Description') ?></h4>
				<?= $this->Text->autoParagraph(h($dictionary->description)); ?>
			</div>
			<div class="related">
				<h4><?= __('Languages') ?></h4>
				<?php if (!empty($dictionary->languages)): ?>
				<table cellpadding="0" cellspacing="0">
					<tr> 
						<th scope="col"><?= __('Name') ?></th> 
						<th scope="col" class="actions"><?= __('Actions') ?></th>
					</tr>
					<?php foreach ($dictionary->languages as $languages): ?>
					<tr> 
						<td><?= h($languages->name) ?></td> 
						<td class="actions">
							<?= $this->Html->link(__('View'), ['controller' => 'Languages', 'action' => 'view', $languages->id]) ?>
							<?= $this->Html->link(__('Edit'), ['controller' => 'Languages', 'action' => 'edit', $languages->id]) ?>
							<?= $this->Form->postLink(__('Delete'), ['controller' => 'Languages', 'action' => 'delete', $languages->id], ['confirm' => __('Are you sure you want to delete # {0}?', $languages->id)]) ?>
						</td>
					</tr>
					<?php endforeach; ?>
				</table>
				<?php endif; ?>
			</div>
		<?php 
		echo $this->Panel->endGroup();
	?>
	</nav>
</div>
<script> 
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
	});
</script> 
