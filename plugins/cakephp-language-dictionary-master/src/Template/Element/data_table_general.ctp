   <?php
//		$finderoptions = json_decode($finderoptions);
   echo $this->Element('pagination_table_general', ['finderoptions'=>$finderoptions,'filterParams'=>$filterParams]);  
 ?>
<div class="row m-0">
	<?php if(EMPTY($addToUrl)){ $addToUrl = []; } ?>
   <?php
        /**/
        echo $this->Form->postLink(
            'Download CSV',
            ['controller'=>'LexicalEntries', 'action' => 'export'],
            ['class'=>'csv-export','data'=>$filterParams]); 
    ?>
    </div>
      <table cellpadding="0" cellspacing="0" class="data-table table table-striped table-hover table-bordered table-sm" id="lexicalEntriesIndexTable">
       <?php
         echo $this->Html->tableHeaders( $dataEcclector, ['class'=>'col-12'], []);
       ?>
        <tbody>
            <?php foreach ($lexicalEntries as $lexicalEntry): ?>
            <tr class="entry-list-row col-12"data-row-id="<?php echo $lexicalEntry->id; ?>" data-item-id="<?php echo $lexicalEntry->id; ?>">
			    <td class="thumbsndtd col-1 wordpopituptd" data-bs-toggle='modal' data-bs-target='#ModalBox'>
			    <div class="thumbsnd entrypreview" data-word-id="<?php echo $lexicalEntry->id; ?>" data-img-id="<?php
					    if(!EMPTY($lexicalEntry->sense->cover_img->id))
					    {
						    echo $lexicalEntry->sense->cover_img->id;
					    }?>">
				    <script>	
					    $(document).ready(function() {
					    	<?php
							    if(!EMPTY($lexicalEntry->sense->cover_sound->id))
							    {
							    ?>
								    getCoverSound(<?php echo $lexicalEntry->sense->cover_sound->id; ?>, <?php echo $lexicalEntry->id; ?>, 'entrypreview');
							    <?php
							    }
						    ?>
					    });
				    </script>
			    </div>
			    </td> 
                <td class="col-1 col-lg-1" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($lexicalEntry->result_order) ?></td>           
                <td class="wordpopituptd col-4 col-lg-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($lexicalEntry->name) ?></td>
                <td class="wordpopituptd col-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($lexicalEntry->translated) ?></td>
                <td class="wordpopituptd d-none d-xl-table-cell col-xl-1"><?php
                if(EMPTY($lexicalEntry->trashed))
                {
                ?>
                <?= h($lexicalEntry->modified) ?>
                <?php
                }
                else
                {
                    echo $lexicalEntry->trashed;
                }
                ?></td>                
                <td class="wordpopituptd d-none d-xl-table-cell col-xl-1"><?= h($lexicalEntry->created) ?></td>
                <td class="actions m-0-xs p-0-xs m-1-sm p-1-sm">
				  <div class="btn-group">
					<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
					   <span class="d-none d-lg-inline"><?= __('⚙') ?></span>
					</button>
					<div class="dropdown-menu">
						
					<?php
						echo "<div class='trashActions";
						if(!EMPTY($lexicalEntry->trashed))
						{
							echo " showTrashActions";
						}
						echo "'>";
						if($this->UserAuth->HP( 'LexicalEntries', 'restore', 'LanguageDictionary')) 
						{
							echo $this->Html->link( _('↺'), ['controller' => 'LexicalEntries', 'action' => 'restore', $lexicalEntry->id], ['class'=>'btn btn-restore dropdown-item', 'target'=>'_blank', 'data-target'=>'restore', 'data-item-id'=>$lexicalEntry->id]);
						}
						if($this->UserAuth->HP( 'LexicalEntries', 'delete-trash', 'LanguageDictionary')) 
						{
							echo $this->Html->link( _('🗑'), ['controller' => 'LexicalEntries', 'action' => 'delete-trash', $lexicalEntry->id],
							    [ 
								    'escape' => false,
								    'class'=>'btn btn-delete dropdown-item trashActionLink', 
								    'target'=>'_blank', 
								    'data-bs-target'=>'delete-trash', 
								    'data-bs-word'=>$lexicalEntry->name, 
								    'data-item-id'=>$lexicalEntry->id, 
								    'data-table-name'=>'language-dictionary/lexical-entries', 
								    'data-deleted-view'=>	['deleted_view']
							    ]
							    ); ?>
						<?php
						}
							echo "</div>";
						echo "<div class='entryActions";
						if(EMPTY($lexicalEntry->trashed))
						{ 
							echo " showEntryActions";
						}
						echo "'>"; 
						$editUrl = $this->Paginator->generateUrl($finderoptions, 'LexicalEntries');
						// echo var_dump($editUrl);
							if($this->UserAuth->HP( 'LexicalEntries', 'view', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postButton(__('🔬<span class="d-none d-lg-inline">view</span>'), ['controller' => 'LexicalEntries', 'action' => 'view', $lexicalEntry->id], [ 'data'=>['backUrl'=>$editUrl],'class'=>'actionlink dropdown-item', 'escape'=>false]) ?>
							<?php
							} ?>						 
							<?php
							if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postButton(__('✎<span class="d-none d-lg-inline"> edit</span>'), ['controller' => 'LexicalEntries', 'action' => 'edit', $lexicalEntry->id], [ 'data'=>['backUrl'=>$editUrl],'class'=>'actionlink dropdown-item', 'escape'=>false]) ?>
							<?php
							} ?>
							<?php
								if($this->UserAuth->HP( 'LexicalEntries', 'ajax-delete', 'LanguageDictionary')) 
								{?> 
									<?= $this->Html->link(__('Delete'), ['controller' => 'LexicalEntries', 'action' => 'ajax-delete', $lexicalEntry->id], ['class'=>'btn-ajax-delete dropdown-item', 'data-target'=>'delete', 'data-item-id'=>$lexicalEntry->id, 'data-table-name'=>'language-dictionary/lexical-entries']) ?>
								<?php
								}
							 ?>
					</div>
				  </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
       <?php
//		$finderoptions = json_decode($finderoptions);
   echo $this->Element('pagination_table_general', ['finderoptions'=>$finderoptions,'filterParams'=>$filterParams]);  
 ?>
    <script>
	
$(document).ready(function() {
	
	addImageToList('data-table', 'thumbsnd');
	/**/
	// $('#pagination-container .pagination li a').click(function (event) {
	// 	event.preventDefault();
	// 	var thisHref = $(this).attr("href");
	// 	if (!thisHref) {
	// 		return false;
	// 	}
	// 	//  if( 1 )
	// 	if( !$(this).hasClass('alink') &&  !$(this).hasClass('deleteActionLink')  )
	// 	{
	// 		$.ajax({
	// 				type: 'get',
	// 				data: <?php echo json_encode($finderoptions); ?>,
	// 				url: thisHref+'<?php if(!EMPTY($addToUrl)){echo rawurldecode("&".$addToUrl); } ?>',
	// 				beforeSend: function(xhr) {
	// 					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	// 					//$('#pagination-container').hide(23);
	// 					$("#loading").show(20); 
	// 				},
	// 				success: function(response) {
	// 					if (response.error) {
	// 						alert(response.error);
	// 						console.log(response.error);
	// 					} 
	// 					if(response.content)
	// 					{
	// 						$('#pagination-container').html(response.content);
	// 					}
	// 					else
	// 					{
	// 						//console.log(response);
	// 						$('#pagination-container').html(response);
	// 					}
	// 				},
	// 				error: function(e) {
	// 					alert("An error occurred: " + e.responseText.message);
	// 					console.log(e);
	// 				},
	// 				complete: function(string){
	// 					document.body.scrollTop = 0;
	// 					document.documentElement.scrollTop = 0;
	// 					//$("#pagination-container").show(200); 
	// 					$("#loading").hide(20); 
	// 				} 
	// 			});
	// 		return false;
	// 	}
	// 	else
	// 	{
	// 		if(!$(this).hasClass('alink') && !$(this).hasClass('deleteActionLink'))
	// 		{
	// 			window.location.href = thisHref;
	// 		}
	// 	}
	// });
// });
	/**/

/**/
	$('#pagination-container .psorting a').click(function (event) {
		event.preventDefault();
		var thisHref = $(this).attr("href");
		if (!thisHref) {
			return false;
		}
		//  if( 1 )
		if( !$(this).hasClass('alink') &&  !$(this).hasClass('deleteActionLink')  )
		{
			$.ajax({
					type: 'post',
					data: <?php echo json_encode($finderoptions); ?>,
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
	$('#ModalBox').on('show.bs.modal', function (event) {
			var thisword = $(event.relatedTarget) // Button that triggered the modal
			var thisrow = thisword.parent() // Button that triggered the modal
			var entryid = thisrow.data('row-id') // Extract info from data-* attributes 
			// If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
			// Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
			$.ajax({
			type: "GET",
			url: "<?= $this->Url->build([
				 "plugin" => "LanguageDictionary",
				 "controller" => "LexicalEntries",
				 "action" => "wordPopup",
				 ]) ?>/"+ entryid +"/",
			success: function(data) {
			  // data is ur summary
			  $('#ModalBox div.modal-body').html(data); 
			}
			}); 
			var modal = $(this) 
		});
		$('#ModalBox').on('hide.bs.modal', function (event) {
			  $('#ModalBox div.modal-body').html(''); 
		});	
		
});

	function getCoverImg(coverimgid, wordid, prefix)
	{
		$.ajax({
			type: "GET",
			url: "/digital-asset-manager/assets/get-dam-thumbs",
			data: "id=" + coverimgid+"&assettype=coverimg", // appears as $_GET['id'] @ your backend side
			success: function(response) {
			  // data is ur summary
			  // $('#'+prefix+wordid).append(response); 
			  $('.'+prefix+'[data-word-id='+wordid+']').append(response); 

			}
		}); 
	 }
	 
	function getCoverSound(coversndid, wordid, prefix)
	{
		$.ajax({
			type: "GET",
			url: "/digital-asset-manager/assets/get-dam-thumbs",
			data: "id=" + coversndid+"&assettype=coversound", // appears as $_GET['id'] @ your backend side
			success: function(response) {
			  // data is ur summary
			  $('.'+prefix+'[data-word-id='+wordid+']').prepend(response); 
			}
		}); 
	 }
</script>

<!-- DIALOG BOX w/ INNER-LAYOUT -->
<!-- Modal -->
<div class="modal fade" id="ModalBox" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h4 class="modal-title text-start text-white" id="myModalLabel">Word Information</h4>
        <button type="button" class=" bg-danger btn btn-close btn-danger float-end" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer bg-secondary">
        <button type="button" class="btn btn-secondary text-white" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
