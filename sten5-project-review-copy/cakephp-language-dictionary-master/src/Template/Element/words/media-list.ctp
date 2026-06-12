<?php
/*
	this is the list of Stories
*/
?> 
<div class="card bg-primary" id="updateImageIndex">
 
  <div class="card-header text-white py-0">
	<div class="row">
		<div class="col col-8 col-lg-8">
		<h5>media attachments</h5>
		</div>
		<div class="col col-2 col-lg-2"><?php
		echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus', 'data-bs-target'=>'#mediaModal', 'data-bs-toggle'=>'modal']);
	?>
		</div>
		<div class="col col-2 col-lg-2">
			<div class="wordsaveddiv">&nbsp;</div>
		</div>
	</div>
  </div>
  <div class="card-body p-2"> 
   <div class="bg-light"> 

    <table class="table table-striped table-bordered table-hover table-responsive table-sm" id="medialisttable" data-modal-target="#mediaModal">
		<thead class="usagethead">
			<tr>
			    <?php
						if($this->UserAuth->HP( 'LexicalEntries', 'save', 'LanguageDictionary')) 
						{
						?>
			   			 <th style='width: 10px;'><?php echo $this->Html->icon('check'); ?></th>
						<?php
						}
					?>
			    <th style='width: 150px;'><?php echo  __('img'); ?></th>
			    <th style='width: 250px;word-wrap: break-word;'><?php echo __('Title'); ?></th>
			    <th style='width: 550px; overflow: hidden;word-wrap: break-word;'><?php echo __('Description'); ?>
			    <th style='width: 65px;'><?php echo __('⚙');?></th>
		    </tr>
	    </thead>
	    <tbody>
    <?php   if (!empty($lexicalEntry->assets) AND $lexicalEntry->assets != "nothinghere") {
			    foreach($lexicalEntry->assets as $row)
			    {
					if(!EMPTY($row->image_asset))
					{
						$thumbpath = DS."img".DS.$this->Image->imageUrl( $row->image_asset, 
							'small',
							[ "extension"=>$row->image_asset->extension, "alt" => $row->name ]
						);
					}
					elseif(!EMPTY($row->media_asset))
					{
					$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $row->media_asset['path']);
					$VwithoutExt = $withoutExt.'.cb7ab36c.webm';
					$addextarr = [4=>'png', 5=>'jpg'];
					$addext = $addextarr[$row->asset_type_id];
					$IwithoutExt = DS."img".DS.$withoutExt.'.d3fab463.'.$addext;
					$thumbpath = $IwithoutExt;
					}
					elseif(!EMPTY($row->file_asset))
					{
						$thumbpath = $this->Dam->damUrl( $row->file_asset, 
							'mediathumb'
						);
					}
				    echo "<tr>";
				    
					if($this->UserAuth->HP( 'LexicalEntries', 'save', 'LanguageDictionary')) 
					{
						echo "<td style='width: 10px;'>"; 
						echo $this->Form->checkbox('active', 
							array('label'=> false, 
								'class' => 'mediaapprove',
								'data-id' => $row->_joinData->id,
								'data-asset-id' => $row->id,
								'data-name' => $row->name,
								'data-asset-type' => $row->asset_type_id,
								'data-image' => $thumbpath,
								'value'=> $row->_joinData->active,
								'checked'=> $row->_joinData->active,
								'style'=>'width: 10px;'
							 )
						 );
						echo "<div id='approvethisdiv".$row->_joinData->id."'>&nbsp;</div>";
						echo "</td>"; 
				    }
				    
				    echo "<td style='width: 150px;'>"; 
					echo "<div id='preview".$row->id."' class='thumbsnd'>";

			if(!EMPTY($thumbpath))
			{
				echo $this->Html->image( $thumbpath,
					[ "alt" => $row['name'] ]
				);
			}
							if(!EMPTY($row->media_asset))
							{ ?> 
							<script>
								$( document ).ready(function() {
								getCoverSound(<?= $row->id; ?>, <?= $row->id; ?>, 'preview');
								});
							</script>
							<?php
							} 
				   
				    echo "</div></td>";
				    echo "<td style='width: 250px;word-wrap: break-word;word-break: break-all;'>";
				    echo $row['name'];
				    echo "</td>";
				    echo "<td style='width: 550px; '>";
				    // if(!EMPTY($row->media_asset))
					// { 
					//     echo $this->Html->link('↧ download', '/files/'.$row->media_asset['path'], ['download'=>$row->media_asset['filename'], 'class'=>['btn btn-primary'] ]);
					// }
				    echo substr($row['description'], 0, 75);
					echo "<div class='credit_accordion_div'>"; 
					if(!EMPTY($row->attributions))
					{
						?>
						<h3>credits</h3>
						<div>
							<p>
								<dl> 
											<?php
													$personlist = "";
													foreach($row->attributions as $credit)
													{ 
														$personlist .= "<dt>".$credit->type.":</dt>";
														$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
													}
													echo $personlist;
											?>  
								</dl>

									
							</p>
						</div>


						<?php
					}
					echo "</div>";
				    echo "</td>";
		
			    // action menu IF you're admin
				    echo "<td>";
				    echo "<div class='btn-actions btn-group'>"; 
					echo '<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">⚙</button>';
						echo '<div class="dropdown-menu">';
						if($row['id'] != $lexicalEntry->coverimg && $row['id'] != $lexicalEntry->coversound)
						{
							if($this->UserAuth->HP( 'LexicalEntries', 'delete', 'LanguageDictionary')) 
							{
								if(!EMPTY($row->media_asset))
								{ 
								    echo $this->Html->link('↧ download', '/files/'.$row->media_asset['path'], ['download'=>$row->media_asset['filename'], 'class'=>'btn btn-primary dropdown-item' ]);
								}
								echo $this->Form->postButton(__('🗑️Delete'), 
									[
										'plugin' => 'DigitalAssetManager', 
										'controller' => 'Attachments', 
										'action' => 'delete',  
										$row->_joinData->id
									], 
									[
										//'confirm' => __('Are you sure you want to delete # {0}?', $row->_joinData->id), 
										'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;',
										'class' => 'btn dropdown-item',
										'data-bs-target' => 'delete',
										'data-item-id' => $row->_joinData->id,
										'data-table-name' => 'digital-asset-manager/attachments',
										'data-modal-target' => 'mediaModal'
									]);
							}
						}
						else
						{
							if(!EMPTY($row->media_asset))
							{ 
							    echo $this->Html->link('↧ download', '/files/'.$row->media_asset['path'], ['download'=>$row->media_asset['filename'], 'class'=>'btn btn-primary dropdown-item' ]);
							}
							echo "locked";
						}
						if($this->UserAuth->HP( 'Assets', 'edit', 'DigitalAssetManager')) 
						{
							echo $this->Html->link(__('Edit'), ['plugin'=>'DigitalAssetManager', 'controller' => 'Assets', 'action' => 'edit', $row['id'] ],['class'=>'btn btn-view dropdown-item', 'data-bs-toggle'=>'modal','data-bs-target'=>'#medialisteditmodal', 
							'data-title'=>'Word List View']);
						}
						echo "</div>";
				    echo "</div>";
				    echo "<div id='savedpromote".$row['id']."'></div>";
				    echo "</td>";
			
				    echo "</tr>";
			    }
		    } else {
			    echo "<tr><td colspan=5><br/><br/>".__('No Data')."</td></tr>";
		    } ?>
	    </tbody> 
    </table> 
   </div>
  </div>
<div class="modal fade" id="mediaModal" tabindex="-1" role="dialog" aria-labelledby="mediaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-light">
                 <h4 class="modal-title text-start" id="mediaModalLabel">Modal title</h4>
                <button type="button" class="btn-close bg-danger float-end" data-bs-dismiss="modal"></button>

            </div>
            <div class="media-modal-body"></div>
            <div class="modal-footer media-modal-footer bg-secondary">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-media-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade modaladdrow" id="medialisteditmodal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title  text-start">Asset Edit</h5>
        <button type="button" class="btn-close bg-danger float-end" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
	  </div>
      <div class="modal-footer media-edit-modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
		<button type="button" class="btn btn-primary btn-media-save">Save changes</button>
      </div>
	</div>
  </div>
</div> 
    <script>

	$(".btn-plus[data-bs-target='#mediaModal']").click(function(event) {
			event.preventDefault(); 
		  var modalBody = $('<div id="mediaModalContent"></div>');
		  var modalForm = $('<form role="form" id="mediaModalFormEdit" name="mediaModalForm" action="<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "addAsset", $lexicalEntry->id  ]); ?>" id="mediaModalForm" method="post"></form>'); 
		   var formGroup = $('<div class="form-group"></div>');
		   formGroup.append('<input type="hidden" name="asset_id" id="assets-0-asset-id" value="" />'); 
		   formGroup.append('<input type="hidden" name="foreign_key" id="assets-0-foreign-key" value="<?php echo $lexicalEntry->id; ?>" />'); 
		   formGroup.append('<input type="hidden" name="model" id="assets-0-model" value="Words" />'); 
		   formGroup.append('<input type="hidden" name="type" id="assets-0-type" value="WordMedia" />'); 
		   formGroup.append('<img src="/img/default.png" id="assets-0-asset-idthumb" alt="picture" style="height: 100px;" onclick="BrowseServer(0, \'image\', \'assets-0-asset-id\')">');
		   formGroup.append('<button type="button" id="assets-0-imagebrowserbutton" onclick="BrowseServer(0, \'image\', \'assets-0-asset-id\')">File Browser</button>'); 
		   modalForm.append(formGroup); 
	  modalBody.append(modalForm);
	  $('.media-modal-body').html(modalBody);
	});

 
	    <?php
		    //echo $updatechecksscript;
		    ?>
 $(document).ready(function() {
	 
	$('#mediaModal').on('click', '.btn-media-save', function(e) {
		e.preventDefault();
		var thismodal = $(this);
		var form = $("#mediaModalFormEdit");
	    // var form = thismodal.closest("form");
		var formData = form.serialize();
		// send form with ajax
		$.ajax({
			type: "POST",
			url: form.attr('action'),
			datatype: 'html',
			data: formData,
			error: function( xhr )
			{
				$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
			},
			success: function( data )
			{
				$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				$('#medialisttable').prepend(data);
			},
			complete: function()
			{
			   $('#mediaModal').modal('hide');
			}
		});
	});
	$('#mediaModal').on('click', '.media-edit-modal-footer .btn-media-save', function(e) {
		var thismodal = $(this);
	    var form = thismodal.closest("form");
	    $.ajax({
		    type: 'POST',
		    url: form.attr('action'),
		    data: formData,
		    beforeSend: function(xhr) {
			    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded'); 
			    $("#loading").show(200);  
		    },
		    error: function( xhr )
		    {
		       $('.wordsaveddiv').show();
			    $('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
		    },
		    success: function( data )
		    {
		       $('.wordsaveddiv').show();
			    $('.wordsaveddiv').html('<div style="color:green;">saved</div>');
		    },
		    complete: function()
		    {
		        $("#loading").hide(200);  
		       $('.wordsaveddiv').hide(8900);
		       $('#medialisteditmodal').modal('hide');
		    },
		    dataType: 'json',
		    global: false
	    }); /**/
	});
//$("#medialisteditmodalform").submit(function(e){
//    e.preventDefault();
//	var form = $("#medialisteditmodalform");
//	var formData = form.serialize();
//	$.ajax({
//		type: 'POST',
//		url: form.attr('action'),
//		data: formData,
//		beforeSend: function(xhr) {
//			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded'); 
//			$("#loading").show(200);  
//		},
//		error: function( xhr )
//		{
//		   $('.wordsaveddiv').show();
//			$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
//		},
//		success: function( data )
//		{
//		   $('.wordsaveddiv').show();
//			$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
//		},
//		complete: function()
//		{
//		    $("#loading").hide(200);  
//		   $('.wordsaveddiv').hide(8900);
//		   $('#medialisteditmodal').modal('hide');
//		},
//		dataType: 'json',
//		global: false
//	}); /**/
//});
		$('#medialisteditmodal').on('show.bs.modal', function(event){
			var button = $(event.relatedTarget) // Button that triggered the modal
			var thishref = button.attr('href') // Extract info from data-* attributes
			// If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
			// Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
			var modal = $(this)
			if(thishref)
			{
				modal.find('.modal-body').load(thishref);
			}
		});
	$('.credit_accordion_div').accordion({
      active: false,
      collapsible: true,
      heightStyle: "content",
      width: 300
    });


   $('.promoteimage').click(function(event) {
		event.preventDefault();
		var damid = $(this).data('imgid');
		var wordid = $(this).data('wordid');
		var thisrimg = $(this).data('rimg');
		promote_to_cover(wordid, damid, thisrimg);
	});
  $('#medialisttable').on('change', '.mediaapprove', function(event) {
		event.preventDefault();
		var thisid = $(this).data('id');
		var assetid = $(this).data('asset-id');
		var thisname = $(this).data('name');
		var thisimage = $(this).data('image');
		var thistype = $(this).data('asset-type');
		if($(this).val() == 1)
		{
			var thisval = 0;
		}
		else
		{
			var thisval = 1;
			if(thistype == 4)
			{ 
					//var aDropdown = $("#choosecoversound").msDropdown().data("dd");
					$('#choosecoversound').append('<option value="'+assetid+'" data-content="<img src=\''+thisimage+'\' height=\'45px\'>">'+ thisname+'</option>');
				//	$('#choosecoversound').selectpicker('refresh');

					//aDropdown.add({text:thisname, value:assetid, description:thisname, image:thisimage, className:'', title:thisname});
			}
			else if(thistype == 6)
			{ 
					//var oDropdown = $("#choosecoverimg").msDropdown().data("dd");
					$('#choosecoverimg').append('<option value="'+assetid+'" data-content="<img src=\''+thisimage+'\' height=\'45px\'>">'+ thisname+'</option>');
					//oDropdown.add({text:thisname, value:assetid, description:thisname, image:thisimage, className:'', title:thisname});
					//$('#choosecoverimg').selectpicker('refresh');
			}
		}
		approve_media( thisid, thisval, 'approvethisdiv'+thisid);
   });
  
 }); 
    </script>
</div>
