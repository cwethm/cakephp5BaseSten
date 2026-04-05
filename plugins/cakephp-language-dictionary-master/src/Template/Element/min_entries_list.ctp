     <?php
//		$finderoptions = json_decode($finderoptions);
        // Change a template
        $this->Paginator->setTemplates([
            'first' => '<li class="page-item first"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
            'prevActive' => '<li class="page-item prev"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
            'prevDisabled' => '',
            'nextDisabled' => '',
            'number' => '<li class="page-item"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
            'current' => '<li class="page-item active"><em><a class="page-link" href="">{{text}}</a></em></li>',
            'nextActive' => '<li class="page-item next"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
            'last' => '<li class="page-item last"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
        ]);
    ?>  
	<div class="row paginator pagination m-0  bg-light text-dark border">
        	<div class="col-1 col-grow-1">
		    <p class="mx-auto my-1 align-middle text-center">
		   		 <?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}')]) ?>
		    </p>
		    </div>
        	<div class="col-6">
			<ul class="paginator pagination justify-content-center m-0">
		        <?= $this->Paginator->first('<< ' . __('first')) ?>
		        <?= $this->Paginator->prev('< ' . __('previous')) ?>
		        <?= $this->Paginator->numbers() ?>
		        <?= $this->Paginator->next(__('next') . ' >') ?>
		        <?= $this->Paginator->last(__('last') . ' >>') ?>
		    </ul>
		    </div>
		    <div class="col-2 col-grow-1 text-center">
		  	 <p class="mx-auto my-1 align-middle text-center"> <?= $this->Paginator->counter(['format' => __('{{count}} Words')]) ?></p>
		    </div>
		    <div class="col-2 col-grow-1 text-center">
		  	 <p class="mx-auto my-1 align-middle text-center">
		  	 <?php
                // Define which limit options you want.
                echo $this->Paginator->limitControl([20 => 20, 50 => 50, 100 => 100, 200 => 200], 20, ['label'=>'choose limit', 'placeholder'=>'change page limit', 'class'=>'limitcontrol m-0 p-0']);
            ?>
            </p>
		    </div>
    </div>
    
    <div class="row m-0">
   <?php  
        /**/
        echo $this->Form->postLink(
            'Download CSV',
            ['controller'=>'LexicalEntries', 'action' => 'export'],
            ['class'=>'csv-export','data'=>$filterParams]); 
    ?>
    </div>
      <table cellpadding="0" cellspacing="0" class="table table-striped table-hover table-bordered table-sm" id="lexicalEntriesIndexTable">
        <thead>
            <tr class="col-12">
<!--                <th class="psorting thumbsndtd col"scope="col"><?= $this->Paginator->sort('id') ?></th>-->
			<th class="psorting thumbsndtd col-1"><?php echo  __('media'); ?></th>
                <!-- // <th scope="col"><?= $this->Paginator->sort('slug') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('entry_type') ?></th> -->
                <th class="psorting col-3 col-lg-3" scope="col"><?= $this->Paginator->sort('name') ?></th>
                <th class="psorting col-3" scope="col"><?= $this->Paginator->sort('translated') ?></th>
                <!-- <th scope="col"><?= $this->Paginator->sort('part_of_speech') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('language_id') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('coverimg') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('coversound') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('tag_count') ?></th> -->
                <!-- <th scope="col"><?= $this->Paginator->sort('trashed') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('user_id') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('created_by') ?></th> -->
                <!-- // <th scope="col"><?= $this->Paginator->sort('modified_by') ?></th> -->
                <?php
				 /**/
				if(!EMPTY($trashed) && $trashed == 'only-trashed') 
				{ ?>
                    <th class="psorting d-none d-xl-table-cell col-xl-1"><?= $this->Paginator->sort('trashed') ?></th>
                    <?php 
				}
				?>
                <?php
				 /**/
				if($this->UserAuth->isAdmin()) 
				{ ?>
                    <th class="psorting d-none d-xl-table-cell col-xl-1" scope="col"><?= $this->Paginator->sort('result_order') ?></th>
                    <?php
				}
				?>
                <th class="psorting d-none d-xl-table-cell col-xl-1" scope="col"><?= $this->Paginator->sort('created') ?></th>
                <th class="psorting d-none d-xl-table-cell col-xl-1" scope="col"><?= $this->Paginator->sort('modified') ?></th>
				<th class="actions col-1"><?= __('⚙') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lexicalEntries as $lexicalEntry): ?>
            <tr class="entry-list-row col-12" data-row-id="<?php echo $lexicalEntry->id; ?>">
<!--                <td class="thumbsndtd col"><?= $this->Number->format($lexicalEntry->id) ?></td>-->

			<td class="thumbsndtd col-1 wordpopituptd" data-bs-toggle='modal' data-bs-target='#ModalBox'>
			<div class="thumbsnd entrypreview" data-word-id="<?php echo $lexicalEntry->id; ?>">
				<?php // echo "<span data-asset-id=".$lexicalEntry->senses->cover_img->id." class='listthumb'></span>"; ?>
				<script>	
					$(document).ready(function() {
						<?php
							if(!EMPTY($lexicalEntry->sense->cover_img->id))
							{?>
								getCoverImg(<?php echo $lexicalEntry->sense->cover_img->id; ?>, <?php echo $lexicalEntry->id; ?>, 'entrypreview');
							<?php
							}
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
                <!-- // <td><?= h($lexicalEntry->slug) ?></td> -->
                <!-- // <td><?= h($lexicalEntry->entry_type) ?></td> -->
                <td class="wordpopituptd col-4 col-lg-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($lexicalEntry->name) ?>
                
				<?php
				// echo var_dump($lexicalEntry);

					//echo var_dump($lexicalEntry->senses);
				?>
				
				<!--image

				 here-->
                </td>
                <td class="wordpopituptd col-4" data-bs-toggle='modal' data-bs-target='#ModalBox'><?= h($lexicalEntry->translated) ?></td>
                <!-- <td><?= h($lexicalEntry->part_of_speech) ?></td> -->
                <!-- // <td><?= $lexicalEntry->has('language') ? $this->Html->link($lexicalEntry->language->name, ['controller' => 'Languages', 'action' => 'view', $lexicalEntry->language->id]) : '' ?></td> -->
                <!-- // <td><?= $this->Number->format($lexicalEntry->coverimg) ?></td> -->
                <!-- // <td><?= $this->Number->format($lexicalEntry->coversound) ?></td>
                // <td><?= $this->Number->format($lexicalEntry->tag_count) ?></td> -->
                <!-- <td><?= h($lexicalEntry->trashed) ?></td> -->
                <!-- // <td><?= $lexicalEntry->has('user') ? $this->Html->link($lexicalEntry->user->id, ['controller' => 'Users', 'action' => 'view', $lexicalEntry->user->id]) : '' ?></td> -->
                <!-- // <td><?= $this->Number->format($lexicalEntry->created_by) ?></td> -->
                <!-- // <td><?= $this->Number->format($lexicalEntry->modified_by) ?></td> -->
                <?php
				 /**/
				if(!EMPTY($trashed) && $trashed == 'only-trashed') 
				{ ?>
                    <td class="wordpopituptd d-none d-xl-table-cell col-xl-1"><?= h($lexicalEntry->trashed) ?></td>
                    <?php 
				}
				?>
                <?php
				 /**/
				if($this->UserAuth->isAdmin()) 
				{ ?>
                    <td class="wordpopituptd d-none d-xl-table-cell col-xl-1"><?= h($lexicalEntry->result_order) ?></td>
                    <?php 
				}
				?>
                <td class="wordpopituptd d-none d-xl-table-cell col-xl-1"><?= h($lexicalEntry->created) ?></td>
                <td class="wordpopituptd d-none d-xl-table-cell col-xl-1"><?= h($lexicalEntry->modified) ?></td>
                <td class="actions col-1">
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
							if($this->UserAuth->HP( 'LexicalEntries', 'view', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postButton(__('🔬<span class="d-none d-lg-inline">view</span>'), ['controller' => 'LexicalEntries', 'action' => 'view', $lexicalEntry->id], [ 'data'=>$finderoptions,'class'=>'actionlink dropdown-item', 'escape'=>false]) ?>
							<?php
							} ?>						 
							<?php
							if($this->UserAuth->HP( 'LexicalEntries', 'edit', 'LanguageDictionary')) 
							{?> 
							<?= $this->Form->postLink(__('✎<span class="d-none d-lg-inline"> edit</span>'), ['controller' => 'LexicalEntries', 'action' => 'edit', $lexicalEntry->id], [ 'data'=>$finderoptions,'class'=>'actionlink dropdown-item', 'method'=> 'POST', 'escape'=>false]) ?>
							<?php
							} ?>
							<?php
								if($this->UserAuth->HP( 'LexicalEntries', 'ajax-delete', 'LanguageDictionary')) 
								{?> 
								
							<?= $this->Form->postLink(__('🗑<span class="d-none d-lg-inline"> delete</span>'), ['controller' => 'LexicalEntries', 'action' => 'ajaxDelete', $lexicalEntry->id], [ 'class'=>'dropdown-item btn btn-danger', 'method'=> 'POST', 'escape'=>false, 'value'=>'delete', 'data-name'=>'trash','confirm' => 'Are you sure?' ]) ?>
							
								<?php
								}
							 ?>
						</div>
					</div>
				  </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
<div id="delconfirm" class="modal">
  <div class="modal-body">
    <h4 id='rushoer'></h4>
    Are you sure?
  </div>
  <div class="modal-footer">
    <button type="button" data-bs-dismiss="modal" class="btn btn-primary" id="entryActionDelete">Delete</button>
    <button type="button" data-bs-dismiss="modal" class="btn">Cancel</button>
  </div>
</div>

	<div class="row paginator pagination m-0  bg-light text-dark border">
        	<div class="col-3 col-grow-1">
		    <p class="mx-auto my-1 align-middle text-center">
		   		 <?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}')]) ?>
		    </p>
		    </div>
        	<div class="col-6">
			<ul class="paginator pagination justify-content-center m-0">
		        <?= $this->Paginator->first('<< ' . __('first')) ?>
		        <?= $this->Paginator->prev('< ' . __('previous')) ?>
		        <?= $this->Paginator->numbers() ?>
		        <?= $this->Paginator->next(__('next') . ' >') ?>
		        <?= $this->Paginator->last(__('last') . ' >>') ?>
		    </ul>
		    </div>
		    <div class="col-3 col-grow-1 text-center">
		  	 <p class="mx-auto my-1 align-middle text-center"> <?= $this->Paginator->counter(['format' => __('{{count}} Words')]) ?></p>
		    </div>
    </div>

<script>

function removeParam(key, sourceURL) {
    var rtn = sourceURL.split("?")[0],
        param,
        params_arr = [],
        queryString = (sourceURL.indexOf("?") !== -1) ? sourceURL.split("?")[1] : "";
    if (queryString !== "") {
        params_arr = queryString.split("&");
        for (var i = params_arr.length - 1; i >= 0; i -= 1) {
            param = params_arr[i].split("=")[0];
            if (param === key) {
                params_arr.splice(i, 1);
            }
        }
        if (params_arr.length) rtn = rtn + "?" + params_arr.join("&");
    }
    return rtn;
}

function getQueryVariable(variable, sourceURL) {
  var query =  sourceURL.split("?")[1];
  var vars = query.split("&");
  for (var i=0;i<vars.length;i++) {
    var pair = vars[i].split("=");
    if (pair[0] == variable) {
      return pair[1];
    }
  } 
  alert('Query Variable ' + variable + ' not found');
}
$(document).ready(function() {
/**/
    multiRowSelect('#lexicalEntriesIndexTable', 'row-id', 'idsLog');
	$('#pagination-container .pagination li.page-item em a.page-link').click(function (event) {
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

	
	/**/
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
				 ]) ?>",
			data: "id=" + entryid, // appears as $_GET['id'] @ your backend side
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
		
// });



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
        <h4 class="modal-title text-start" id="myModalLabel">Word Information</h4>
        <button type="button" class="btn-close float-end text-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer bg-secondary">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
