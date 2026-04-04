<div id="updateDictionaryWordsIndex"><?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
?> 
<?php 
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);

	$addToUrl = '';
	$urlParams = [];
	$filterParams = [];
	$passedData = [];
	if(!empty($finderoptions)) {
		if(!EMPTY($finderoptions))
		{
			$passedData = $finderoptions;
		} 
		$concat = '';
		$urlParams['pageParams'] = 1; 
		foreach($passedData as $k=>$v) {
			if(strtolower($k) != 'page' && strtolower($k) != 'forms' && strtolower($k) != 'forms%5Bpage%5D' && strtolower($k) != 'forms[page]' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bsort%5D' && strtolower($k) != '_method') {
				if(is_array($v))
				{
					/**/
					if(!EMPTY($v))
					{
						/**/
						foreach($v as $k1=>$v1) {
							if(!EMPTY($v1)&& strtolower($k1) != 'page')
							{
								$arrvals = '';
								$arrvalcommas = '';
								if(is_array($v1))
								{
									foreach($v1 as $k2=>$v2)
									{
										$filterParams[$k][$k1][] = $v2;
										$arrvals .= $arrvalcommas.$v2;
										$arrvalcommas = ',';
									}
								}
								else
								{
									$filterParams[$k][$k1] = $v1;
									$arrvals = $v1;
								}
								if(!EMPTY($arrvals))
								{	
									//$filterParams[$k][$k1] = $arrvals;
									//$addToUrl .= $concat.$k.'['.$k1.']='.$arrvals; 
									$concat = '&';
								} 
							}
							//
							//$concat = '&';
						}
						/**/
					}
					/**/
				} else {
					if(!EMPTY($v))
					{
						$urlParams[$k] = $v;
						$filterParams[$k] = $v;
						//$addToUrl .= $concat.$k.'='.$v; 
						$concat = '&';
					}
				}
			}
		}
		
			//$firstConcatChar = substr($addToUrl, 0, 1);  // returns first character for get Data to make sure it's a ?
		/** /
		if( strlen($addToUrl) > 0 )
		{
			if($firstConcatChar!='&')
			{
				$addToUrl = '&'.$addToUrl;
			}
			else
			{
				//$addToUrl = '?'.$addToUrl;
			}
		}
	/**/
	}
	$addToUrl = http_build_query($filterParams);
	/**/
	if(EMPTY($finderoptions['deleted_view']))
	{
		$finderoptions['deleted_view'] = 0;
	}
	?>
		<script>
		showtrashed =<?=$finderoptions['deleted_view'] ?>;
		jqAddToUrl ="<?= $addToUrl ?>";
		window.history.replaceState({}, document.title, "<?php echo $here; ?>" );

		</script>
	<?php
?>
	<?php //echo $this->element('Usermgmt.paginator', ['updateDivId'=>'updateDictionaryWordsIndex']);?>
<?php if (!empty($lexicalEntries)): ?>
<?php if(!empty($lexicalEntries	)) {
/**/
echo $this->Form->postLink(
    'Download CSV',
    ['controller'=>'dictionaries', 'action' => 'export', 3],
    ['class'=>'csv-export','data'=>$passedData]); 
/**/
$this->Paginator->options(['model' => 'LexicalEntries', 'scope'=>'lexical_entries']);
echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
}?>
<div class="container-fluid m-0 p-0">
	
	<table class="table table-bordered table-condensed table-hover table-sm" id="lexical-entry-list-table" style="">
		<thead>
		<tr class="d-flex">
			<th class="psorting thumbsndtd col"><?php echo  __('cover media'); ?></th>
			<th class="psorting col-4 col-lg-4"><?php echo $this->Paginator->sort('LexicalEntries.name', __('Canonical Form'));?></th>
			<th class="psorting col"><?php echo $this->Paginator->sort('LexicalEntries.translated', __('Translated Form'));?></th>
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
				{?> 
			<th class="psorting d-none d-xl-table-cell col-xl-1"><?php echo $this->Paginator->sort('LexicalEntries.created', __('created Date'));?></th>
			<th class="psorting d-none d-xl-table-cell col-xl-1"><?php echo $this->Paginator->sort('LexicalEntries.modified', __('modified Date'));?></th> 
			<th class="actions col-1"><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($lexicalEntries as $entry): ?>
		<?php
			if(EMPTY($entry->lexical_entry))
			{
				$entry->lexical_entry = $entry;
			}
			if(!EMPTY($entry->lexical_entry->trashed))
			{
				echo "<tr class='alert alert-danger entry-list-row d-flex' data-row-id='".$entry->lexical_entry->id."'>";
			}
			else
			{
				echo "<tr class='entry-list-row d-flex' data-row-id='".$entry->lexical_entry->id."'>";
			}
		?> 
			<td class="thumbsndtd col" style="">
			
			<div id='entrypreview<?php echo $entry->lexical_entry->id; ?>' class='thumbsnd'>
			  <span class='row-multi-selector'>
			    <input type="checkbox" name="data[LexicalEntries][id][]" data-row-id="<?= $entry->lexical_entry->id ?>" id="multicheckbox-<?= $entry->lexical_entry->id ?>" class="regular-checkbox row-select-checkbox" /><label for="multicheckbox-<?= $entry->lexical_entry->id ?>"></label>
			  </span>
				<?php
				if(!EMPTY($entry->lexical_entry->sense->coverimg))
				{ ?> 
				<script>
					$( document ).ready(function() {
						getCoverImg(<?= $entry->lexical_entry->sense->coverimg; ?>, <?= $entry->lexical_entry->id; ?>, 'entrypreview');
					});
				</script>
				<?php
				}
				elseif(!EMPTY($entry->lexical_entry->coverimg))
				{ ?> 
				<script>
					$( document ).ready(function() {
						getCoverImg(<?= $entry->lexical_entry->coverimg; ?>, <?= $entry->lexical_entry->id; ?>, 'entrypreview');
					});
				</script>
				<?php
				}
				if(!EMPTY($entry->lexical_entry->coversound))
				{ ?> 
				<script>
					$( document ).ready(function() {
					getCoverSound(<?= $entry->lexical_entry->coversound; ?>, <?= $entry->lexical_entry->id; ?>, 'entrypreview');
					});
				</script>
				<?php
				}
				elseif(!EMPTY($entry->lexical_entry->sense->coversnd))
				{ ?> 
				<script>
					$( document ).ready(function() {
					getCoverSound(<?= $entry->lexical_entry->sense->coversnd; ?>, <?= $entry->lexical_entry->id; ?>, 'entrypreview');
					});
				</script>
				<?php
				}
				?>
			</div>
			
			</td> 
			<td class="wordpopituptd col-4 col-lg-4"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $entry->lexical_entry->id; ?>" style=''><?= h($entry->lexical_entry->name) ?></td>
			<td class="wordpopituptd col"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $entry->lexical_entry->id; ?>"><?= h($entry->lexical_entry->translated) ?></td>
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
				{?> 
			<td class="wordpopituptd d-none d-xl-table-cell col-xl-1"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $entry->lexical_entry->id; ?>"><?= h($entry->lexical_entry->created) ?></td>
			<td class="wordpopituptd d-none d-xl-table-cell col-xl-1"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $entry->lexical_entry->id; ?>"><?= h($entry->lexical_entry->modified) ?></td>
			<td class="actions col-1">
			  <div class="btn-group">
				<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
				   <span class="d-none d-lg-inline"><?= __('⚙') ?></span>
				</button>
					<div class="dropdown-menu">
					<?php // echo $this->Html->link(__('View'), ['controller' => 'LexicalEntries', 'action' => 'view', $entry->lexical_entry->id]); ?>
					<?php
						echo "<div class='trashActions";
						if(!EMPTY($entry->lexical_entry->trashed))
						{
							echo " showTrashActions";
						}
						echo "'>";
						if($this->UserAuth->HP( 'LexicalEntries', 'restore', 'LanguageDictionary')) 
						{
							echo $this->Html->link( _('↺'), ['controller' => 'LexicalEntries', 'action' => 'restore', $entry->lexical_entry->id], ['class'=>'btn btn-restore dropdown-item', 'target'=>'_blank', 'data-target'=>'restore', 'data-item-id'=>$entry->lexical_entry->id]);
						}
						if($this->UserAuth->HP( 'LexicalEntries', 'trash', 'LanguageDictionary')) 
						{
							echo $this->Html->link( _('🗑'), ['controller' => 'LexicalEntries', 'action' => 'delete-trash', $entry->lexical_entry->id], ['class'=>'btn-trash dropdown-item', 'target'=>'_blank', 'data-target'=>'trash', 'data-item-id'=>$entry->lexical_entry->id]);
						}
							echo "</div>";
						echo "<div class='entryActions";
						if(EMPTY($entry->lexical_entry->trashed))
						{ 
							echo " showEntryActions";
						}
						echo "'>"; 
							?>
							<?php
							if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postLink(__('✎'), ['controller' => 'LexicalEntries', 'action' => 'edit', $entry->lexical_entry->id], [ 'data'=>$passedData,'class'=>'actionlink dropdown-item', 'escape'=>false]) ?>
							<?php
							} ?>
							<?php
								if($this->UserAuth->HP( 'LexicalEntries', 'ajax-delete', 'LanguageDictionary')) 
								{?> 
									<?= $this->Html->link(__('🗑'), ['controller' => 'LexicalEntries', 'action' => 'ajax-delete', $entry->lexical_entry->id], [ 'class'=>'btn btn-delete dropdown-item deleteActionLink', 'target'=>'_blank', 'data-target'=>'delete', 'data-item-id'=>$entry->lexical_entry->id, 'data-table-name'=>'language-dictionary/lexical-entries', 'data-deleted-view'=>$finderoptions['deleted_view']]) ?> 
								<?php
								}
						echo "</div>";
					?>
					</div>
				</div>
			</td>
				<?php
				}
			?>
		</tr> 
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
<?php if(!empty($lexicalEntries	)) {
echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
?>
<?php
}?>
<?php endif; ?>
<script>
	$('.trashActions').hide();
	$('.entryActions').hide();
	$('.showTrashActions').show();
	$('.showEntryActions').show();
    $('#loading').hide(); 
	$('.multi-trashed-action').hide();
	$(".row-select-checkbox").prop("checked", false);
	$('.idsLog').empty();
    if($("#select-multiple-records").data('multi-select-enabled')==1)
	{
		$('.row-multi-selector').show();
		$('.multi-action').show();
		if(showtrashed==1)
		{
			$('.multi-trashed-action').show();
		}
		else
		{
			$('.multi-trashed-action').hide();
		}
	}
	else
	{
		$('.row-multi-selector').hide();
		$('.multi-trashed-action').hide();
	}
	$(document).ready(function() { 
		showtrashed =<?=$finderoptions['deleted_view'] ?>;
/**/
		$('#pagination-container .pagination li a, #pagination-container .psorting a, #pagination-container .actionlinks li a').click(function (event) {
			event.preventDefault();
			var thisHref = $(this).attr("href");
			if (!thisHref) {
				return false;
			}
			//  if( 1 )
			if( !$(this).hasClass('alink') &&  !$(this).hasClass('deleteActionLink')  )
			{
				$.ajax({
						type: 'get',
						//data: <?php //echo json_encode($urlParams); ?>,
						url: thisHref+'<?php if(!EMPTY($addToUrl)){echo rawurldecode("&".$addToUrl); } ?>',
						beforeSend: function(xhr) {
							xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
							//$('#pagination-container').hide(23);
							$("#loading").show(20); 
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
								//console.log(response);
								$('#pagination-container').html(response);
							}
						},
						error: function(e) {
							alert("An error occurred: " + e.responseText.message);
							console.log(e);
						},
						complete: function(string){
							document.body.scrollTop = 0;
							document.documentElement.scrollTop = 0;
							//$("#pagination-container").show(200); 
							$("#loading").hide(20); 
						} 
					});
				return false;
			}
			else
			{
				if(!$(this).hasClass('alink') && !$(this).hasClass('deleteActionLink'))
				{
					window.location.href = thisHref;
				}
			}
		});
		/**/
		$(".btn[data-target='delete']").click(function(event) {
			event.preventDefault(); 
			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
			{
				deleteEntry(this);
			}
			else
			{
				return false;
			}
		});
  $(".btn-restore[data-target='restore']").click(function(event) {
	event.preventDefault(); 
		var thistr = $(this).closest('tr');
		var thisHref = $(this).attr('href');
		if (!thisHref) {
			return false;
		} 
			$.ajax({
					type: 'post', 
					url: thisHref+'/', 
					beforeSend: function(xhr) {
						xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
						//$("#pagination-container").hide(200); 
						$('#loading').show(39);
					},
					success: function(response) {
						if (response.error) {
							alert(response.error);
							console.log(response.error);
						} 
						if(response.content)
						{
								$(thistr).html(response.content);
						}
						else
						{
							//console.log(response);
							$(thistr).html(response);
						}
						$(thistr).removeClass(['alert','alert-danger']);
					},
					error: function(e) {
						alert("An error occurred: " + e.responseText.message);
						console.log(e);
					},
					complete: function(string){
						document.body.scrollTop = 0;
						document.documentElement.scrollTop = 0;
						//$("#pagination-container").show(200); 
						$("#loading").hide(20); 
					}
				});
	});
  $(".btn-trash[data-target='trash']").click(function(event) {
	event.preventDefault(); 
		var thistr = $(this).closest('tr');
		var thisHref = $(this).attr('href');
		var thisid = $(this).data('item-id');
		if (!thisHref) {
			return false;
		} 
		confirm('permanently delete entry id: '+thisid+'?')
		{
			$.ajax({
					type: 'post', 
					url: thisHref+'/', 
					beforeSend: function(xhr) {
						//xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
						//$("#pagination-container").hide(200); 
						$('#loading').show(39);
					},
					success: function(response) {
						if (response.error) {
							alert(response.error);
							console.log(response.error);
						} 
						if(response.content)
						{
								$(thistr).html(response.content);
						}
						else
						{
							//console.log(response);
							$(thistr).html(response);
						}
						$(thistr).removeClass(['alert','alert-danger']);
					},
					error: function(e) {
						alert("An error occurred: " + e.responseText.message);
						console.log(e);
					},
					complete: function(string){
						document.body.scrollTop = 0;
						document.documentElement.scrollTop = 0;
						//$("#pagination-container").show(200); 
						$("#loading").hide(20); 
					}
				});
		}
	});
		$('.wordlistlinks li a').click( function (event) {
			event.preventDefault();
			$("#search_language_select").val($(this).data('language'));
			var media = $(this).data('media-options');
			if(media=='mediaonly')
			{
				$("#media-options-mediaonly").prop('checked', true);
			}

			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
			if(!jqAddToUrl)
			{
				thisHref = thisHref+'/'+jqAddToUrl;
			}
			$('#qsearchform').trigger('submit');
		});
		/**/
		/**/
			$('#ModalBox').on('show.bs.modal', function (event) {
				var thisword = $(event.relatedTarget) // Button that triggered the modal
				var entryid = thisword.data('entry-id') // Extract info from data-* attributes 
				// If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
				// Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
				$.ajax({
				type: "GET",
				url: "<?= $this->Url->build([
					 "plugin" => "LanguageDictionary",
					 "controller" => "LexicalEntries",
					 "action" => "wordPopup",
					 ]) ?>",
				data: "id=" + entryid, // appears as $_GET['id'] @ your backend side
				success: function(data) {
				  // data is ur summary
				  $('#ModalBox div.modal-body').html(data); 
				}
				}); 
				var modal = $(this) 
			});
			$('#ModalBox').on('show.bs.modal', function (event) {
				  $('#ModalBox div.modal-body').html(''); 
			});
			
			
	$("#updateDictionaryWordsIndex").on('click', '.row-select-checkbox', function(event){
		var idsList = "";
		var idsArr = [];
		var rowsSelected = 0;
		$('input.row-select-checkbox:checked').each(function(index){
			idsList += $(this).data('row-id')+",";
			rowsSelected = 1;
		})
		$('.idsLog').html('');
		if(rowsSelected==1)
		{
			$('.multi-action').show(23);
			if(showtrashed==1)
			{
				$('.multi-trashed-action').show(23);
			}
			else
			{
				$('.multi-trashed-action').hide(23);
			}
		}
		else
		{
			$('.multi-action').hide(31);
			$('.multi-trashed-action').hide(23);
		}
		$('.idsLog').html(idsList);
		$('.idsinputfield').val(idsList);
	});
	});
</script> 
<!-- DIALOG BOX w/ INNER-LAYOUT -->
<!-- Modal -->
<div class="modal fade" id="ModalBox" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Word Information</h4>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
	<?= $this->fetch('scriptBottom') ?>
</div>