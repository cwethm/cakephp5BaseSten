<div id="updateTrashedWordsIndex"><?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
?> 
<?php 
	$this->Paginator->options(['model' => 'TrashedForms', 'scope'=>'trashed_forms']);
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
?>
			
	<table class="table table-bordered table-condensed table-hover table-sm" style="width:100%;">
		<tr>
			<th class="psorting"><?php echo  __('id'); ?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('LexicalEntries.name', __('Name'));?></th>
			<th class="psorting"><?php echo $this->Paginator->sort('LexicalEntries.translated', __('Translated'));?></th> 
		</tr>
		<?php foreach ($trashed as $entry): ?>
		<tr>
			<td><?= $entry->lexical_entry->id ?></td>
			<td><?= $entry->lexical_entry->name ?></td> 
			<td><?= $entry->lexical_entry->translated ?></td>  
		</tr> 
		<?php endforeach; ?>
	</table>

<?php 
if(!empty($trashed)) 
{
	echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of trashed entries')]);
}
?>
<script>
	$(document).ready(function() {

		/**/
		$('#lexical-entry-index-trashed-list .pagination li a, #lexical-entry-index-trashed-list .psorting a, #lexical-entry-index-trashed-list .actionlinks li a').click(function (event) {
			event.preventDefault();
			var thisHref = $(this).attr('href');
			if (!thisHref) {
				return false;
			}
			//  if( 1 )
			if( !$(this).hasClass('alink') &&  !$(this).hasClass('deleteActionLink')  )
			{
				$.ajax({
						type: 'get',
						//data: <?php //echo rawurldecode('?render=trashed'); ?>,
						url: thisHref+'<?php echo rawurldecode("&renderview=entry_index_trashed_list"); ?>',
						beforeSend: function(xhr) {
							xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
							$('#lexical-entry-index-trashed-list').html('<div style="width:100%;padding:150px;"><h2 class="ui-widget-header ui-state-alert" style="text-align:center;margin-left:auto;margin-right:auto;">loading words</h2><img src="/img/loader_bar.gif" alt="loading" style="display:block;margin-left:auto;margin-right:auto;width:30%;"></div>');
						},
						success: function(response) {
							if (response.error) {
								alert(response.error);
								console.log(response.error);
							} 
							if(response.content)
							{
								$('#lexical-entry-index-trashed-list').html(response.content);
							}
							else
							{
								//console.log(response);
								$('#lexical-entry-index-trashed-list').html(response);
							}
						},
						error: function(e) {
							alert("An error occurred: " + e.responseText.message);
							console.log(e);
						},
						complete: function(string){
							document.body.scrollTop = 0;
							document.documentElement.scrollTop = 0;
							$("#lexical-entry-index-trashed-list").show(200); 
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
	});
</script>
</div>