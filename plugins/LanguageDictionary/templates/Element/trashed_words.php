<?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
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
			if(strtolower($k) != 'page' && strtolower($k) != 'synonym%5Bdirection%5D' && strtolower($k) != 'synonym%5Bdirection%5D' && strtolower($k) != 'synonym%5Bsort%5D' && strtolower($k) != '_method') {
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
		/** /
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
<?php if (!empty($lexicalEntries)): ?>

	<div class="paginator">
	  <ul class="pagination" style="margin:0px;">
			<?= $this->Paginator->first('<< ' . __('first')) ?>
			<?= $this->Paginator->prev('< ' . __('previous')) ?>
			<?= $this->Paginator->numbers() ?>
			<?= $this->Paginator->next(__('next') . ' >') ?>
			<?= $this->Paginator->last(__('last') . ' >>') ?>
	  <li><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, {{count}} records found')]) ?></li>
	  </ul>
	</div>
	
			
	<table class="table table-striped table-bordered table-condensed table-hover">
		<tr>
			<th class="psorting thumbsnd"><?php echo  __('Preview'); ?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('LexicalEntries.name', __('Canonical Form'));?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('LexicalEntries.translated', __('Translated Form'));?></th>
			<?php
				if($this->UserAuth->HP( 'Words', 'edit')) 
				{?> 
			<th class="psorting tabledate d-none d-lg-block"><?php echo $this->Paginator->sort('LexicalEntries.created', __('created Date'));?></th>
			<th class="psorting tabledate d-none d-lg-block"><?php echo $this->Paginator->sort('LexicalEntries.modified', __('modified Date'));?></th> 
			<th class="actions"><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
		<?php foreach ($lexicalEntries as $entry): ?>
		<tr>
			<td>
			
			<div id='preview<?php echo $entry->id; ?>' class='thumbsnd'>
				<?php
				if(!EMPTY($entry->coverimg))
				{ ?> 
				<script>
					$( document ).ready(function() {
						getCoverImg(<?= $entry->coverimg; ?>, <?= $entry->id; ?>);
					});
				</script>
				<?php
				}
				if(!EMPTY($entry->coversound))
				{ ?> 
				<script>
					$( document ).ready(function() {
					getCoverSound(<?= $entry->coversound; ?>, <?= $entry->id; ?>);
					});
				</script>
				<?php
				}
				?>
			</div>
			
			</td> 
			<td class="wordpopituptd"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $entry->id; ?>"><?= h($entry->name) ?></td>
			<td class="wordpopituptd"  data-toggle='modal' data-target='#ModalBox' data-entry-id="<?php echo $entry->id; ?>"><?= h($entry->translated) ?></td>
			<?php
				if($this->UserAuth->HP( 'Words', 'edit')) 
				{?> 
			<td><?= h($entry->created) ?></td>
			<td><?= h($entry->modified) ?></td>
			<td class="actions">
				<?php // echo $this->Html->link(__('View'), ['controller' => 'LexicalEntries', 'action' => 'view', $entry->id]); ?>
				<?= $this->Html->link(__('Edit'), ['controller' => 'LexicalEntries', 'action' => 'edit', $entry->id]) ?>
				<?= $this->Form->postLink(__('Restore'), ['controller' => 'LexicalEntries', 'action' => 'restore', $entry->id]) ?>
				<?= $this->Form->postLink(__('Delete'), ['controller' => 'LexicalEntries', 'action' => 'delete', $entry->id], ['confirm' => __('Are you sure you want to delete # {0}?', $entry->id)]) ?>
				<?php
				}
			?>
		</tr>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>
	<div class="paginator">
		<ul class="pagination">
			<?= $this->Paginator->first('<< ' . __('first')) ?>
			<?= $this->Paginator->prev('< ' . __('previous')) ?>
			<?= $this->Paginator->numbers() ?>
			<?= $this->Paginator->next(__('next') . ' >') ?>
			<?= $this->Paginator->last(__('last') . ' >>') ?>
		</ul>
		<p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
	</div>
<?php endif; ?>
<script> 
	$(document).ready(function() {
		$('.pagination li a, .psorting a, .actionlinks li a').click( function (event) {
			event.preventDefault();
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
			//  if( 1 )
			if( !$(this).hasClass('alink') &&  !$(this).hasClass('deleteActionLink')  )
			{
				$.ajax({
						type: 'post',
						//data: <?php //echo json_encode($urlParams); ?>,
						url: thisHref+'<?php if(!EMPTY($addToUrl)){echo rawurldecode("&".$addToUrl); } ?>',
						beforeSend: function(xhr) {
							xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
							$('#pagination-container').html('<div style="width:100%;padding:150px;"><h2 class="ui-widget-header ui-state-alert" style="text-align:center;margin-left:auto;margin-right:auto;">loading words</h2><img src="/img/loader_bar.gif" alt="loading" style="display:block;margin-left:auto;margin-right:auto;width:30%;"></div>');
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
						complete: function(string){
							$("#pagination-container").show(200); 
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
					 ]) ?>/"+entryid,
				data: "id=" + entryid, // appears as $_GET['id'] @ your backend side
				success: function(data) {
				  // data is ur summary
				  $('#ModalBox div.modal-body').html(data); 
				}
				}); 
				var modal = $(this) 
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