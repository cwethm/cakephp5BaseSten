<?php
/** *****************************
/*	word list for new lemon modules
/*
/* **************************** /**/
?> 
<?php 
	//$this->Paginator->options(['model' => 'LexicalEntriesWordLists']);
	echo $this->Element('pagination_table_general_lexial_entires_word_list', ['finderoptions'=>$finderoptions,'filterParams'=>$filterParams]);
?>
<?php if(!empty($lexicalEntries	)) { ?>
<?php if(!empty($lexicalEntries	)) {
/**/   
}?>
	<table cellpadding="0" cellspacing="0" class="data-table table table-striped table-hover table-bordered table-sm" id="lexical-entry-word-lists-list-table"> 
       <?php
         echo $this->Html->tableHeaders( $dataEcclector, ['class'=>'col-12'], []);
       ?>
      <tbody>
		<?php 
		foreach ($lexicalEntries as $entry)
		{ ?>
            <tr class="entry-list-row col-12"data-row-id="<?php echo $entry->id; ?>" data-item-id="<?php echo $entry->id; ?>">
                <td style="text-align: center; width:15px" class='col-1' >
                    <input class="checkbox select-row list-row-select-checkbox" name="row-select-check-<?php echo $entry->id; ?>" data-input-id="ids" data-rows-group-id="lexical-entry-word-list-ids" type="checkbox">
                </td>
                <td class="thumbsndtd col-1 wordpopituptd" data-bs-toggle='modal' data-bs-target='#ModalBox'>
                    <div class="thumbsnd entrypreview" data-word-id="<?php echo $entry->lexical_entry->id; ?>" data-img-id="<?php
                            if(!EMPTY($entry->lexical_entry->sense->cover_img->id))
                            {
                                echo $entry->lexical_entry->sense->cover_img->id;
                            }?>">
                        <script>    
                            $(document).ready(function() {
                                <?php
                                    if(!EMPTY($entry->lexical_entry->sense->cover_sound->id))
                                    {
                                    ?>
                                        getCoverSound(<?php echo $entry->lexical_entry->sense->cover_sound->id; ?>, <?php echo $entry->lexical_entry->id; ?>, 'entrypreview');
                                    <?php
                                    }
                                ?>
                            });
                        </script>
                    </div>
                </td>

                <td class="wordpopituptd col-4 col-lg-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($entry->lexical_entry->name) ?></td>
                <td class="wordpopituptd col-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($entry->lexical_entry->translated) ?></td>
			
			<?php
				if($this->UserAuth->HP( 'LexicalEntries', 'edit')) 
				{?>  
			<td class="actions col-1">
			  <div class="btn-group">
				<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
				   <?= __('⚙') ?>
				</button>
					<div class="dropdown-menu">
							<?= $this->Html->link(__('Remove form list'), ['controller' => 'LexicalEntriesWordLists', 'action' => 'ajax-delete', $entry->id], [ 'class'=>'btn btn-delete dropdown-item deleteActionLink', 'target'=>'_blank', 'data-target'=>'delete', 'data-item-id'=>$entry->id, 'data-table-name'=>'language-dictionary/lexical-entries-word-lists', 'data-deleted-view'=>0]) ?> 
							<?php
							if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postLink(__('✎'), ['controller' => 'LexicalEntries', 'action' => 'edit', $entry->lexical_entry->id], [ 'data'=>['closetab'=>'close'],'class'=>'actionlink dropdown-item', 'escape'=>false, 'target'=>'_blank']) ?>
							<?php
							} ?>
					</div>
				</div>
			</td>
				<?php
				}
			?>
		</tr> 
<?php } ?>
		</tbody>
	</table>

<?php if(!empty($wordList->lexical_entries	)) {
// echo $this->element('Usermgmt.pagination', ['paginationText'=>__('Number of Words')]);
?>
<?php
}?>
<?php } ?>
<script>
    
$(document).ready(function() {
    
    addImageToList('data-table', 'thumbsnd');
    /**/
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
                            $('table#lexical-entry-word-lists-list-table tbody').prepend(response.content);
                        }
                        else
                        {
                            //console.log(response);
                            //$('#pagination-container').html(response);
                            $("table#lexical-entry-word-lists-list-table tbody").prepend(response);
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

<script>
    $(document).ready(function() {
        /**/
        $(".btn[data-target='delete']").click(function(event) {
            event.preventDefault(); 
            if(confirm('Are you sure you want to remove #'+$(this).data('item-id')+'?'))
            {
                deleteItem(this);
            }
            else``
            {
                return false;
            }
        });
    $("#lexical-entry-word-lists-list-table").on('change', '.list-row-select-check-all', function (event) {
        $("input.list-row-select-checkbox").prop('checked', $(this).prop('checked') ); //('checked', $(this).prop('checked'));
        var idsList = "";
        var idsArr = [];
        var rowsSelected = 0;
        $('input.list-row-select-checkbox:checked').each(function(index){
            idsList += $(this).data('row-id')+",";
            rowsSelected = 1;
        })
        $('.listidsLog').html('');
        if(rowsSelected==1)
        {
            $('.list-multi-action').show(23);
        }
        else
        {
            $('.list-multi-action').hide(31);
        }
        $('.listidsLog').html(idsList);
        $('.idsinputfield').val(idsList);
        console.log(idsList);
    });
    $("#lexical-entry-word-lists-list-table").on('click', '.list-row-select-checkbox', function(event){
        var idsList = "";
        var idsArr = [];
        var rowsSelected = 0;
        $('input.list-row-select-checkbox:checked').each(function(index){
            idsList += $(this).data('row-id')+",";
            rowsSelected = 1;
        })
        $('.listidsLog').html('');
        if(rowsSelected==1)
        {
            $('.list-multi-action').show(23);
        }
        else
        {
            $('.list-multi-action').hide(31);
        }
        $('.listidsLog').html(idsList);
        $('.idsinputfield').val(idsList);
        console.log(idsList);
    });
    });
</script>