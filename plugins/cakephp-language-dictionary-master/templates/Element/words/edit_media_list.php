<?php
/*
	this is the list of Stories
*/
?>
<div id="updateImageIndex">
 
	<div class="row">
		<div class="col-sm-5">
		<h3>multimedia file attachments</h3>
		</div>
		<div class="col-sm-5"><?php
		echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus', 'data-target'=>'#mediaModal', 'data-toggle'=>'modal']);
	?>
		</div>
		<div class="col-sm-2">
			<div class="wordsaveddiv">&nbsp;</div>
		</div>
	</div>

    <table class="table table-striped table-bordered table-hover" id="medialisttable" data-modal-target="#mediaModal">
		<thead class="usagethead">
			<tr> 
			    <th style='width: 85px;'><?php echo  __('image'); ?></th>
			    <th style=''><?php echo __('Title'); ?></th>
			    <th style=''><?php echo __('Description'); ?>
			    <th style='width: 65px;'><?php echo __('Action');?></th>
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
							[ "alt" => $row->asset['name'] ]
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
				    
				    echo "<td style='width: 85px;'>"; 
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
								getCoverSound(<?= $row->id; ?>, <?= $row->id; ?>);
								});
							</script>
							<?php
							} 
				   
				    echo "</div></td>";
				    echo "<td style=''>";
				    echo $row['name'];
				    echo "</td>";
				    echo "<td style=''>";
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
				    echo "<div class='btn-actions'>";

					if($row['id'] != $lexicalEntry->coverimg && $row['id'] != $lexicalEntry->coversound)
					{
						if ($this->AuthLink->isAuthorized('/LexicalEntries/save')) 
						{
							echo "<div style='width: 50px;'>"; 
							echo $this->Form->checkbox('active', 
								array('label'=> false, 
									'class' => 'mediaapprove',
									'data-id' => $row->_joinData->id,
									'data-name' => $row->name,
									'data-asset-type' => $row->asset_type_id,
									'data-image' => $thumbpath,
									'value'=> $row->_joinData->active,
									'checked'=> $row->_joinData->active,
									'style'=>'width: 55px;'
								 )
							 );
							echo "<span id='approvethisdiv".$row->_joinData->id."'>&nbsp;</span>";
							echo "</div>"; 
						}
						if($this->AuthLink->isAuthorized('/language-dictionary/Words/delete'))
						{
							echo $this->Form->postButton(__('🗑️Delete'), 
								[
									'plugin' => 'DigitalAssetManager', 
									'controller' => 'Attachments', 
									'action' => 'delete',  
									$row->_joinData->id
								], 
								[
									'confirm' => __('Are you sure you want to delete # {0}?', $row->_joinData->id), 
									'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;',
									'class' => 'btn',
									'data-target' => 'delete',
									'data-item-id' => $row->_joinData->id,
									'data-table-name' => 'digital-asset-manager/attachments',
									'data-modal-target' => 'mediaModal'
								]);
						}
					}
					else
					{
						echo "cover media cannot be deleted. remove it from cover on Word Data tab.";
					}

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

<div class="modal fade" id="mediaModal" tabindex="-1" role="dialog" aria-labelledby="mediaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"> <span aria-hidden="true" class="">×   </span><span class="sr-only">Close</span>

                </button>
                 <h4 class="modal-title" id="mediaModalLabel">Modal title</h4>

            </div>
            <div class="media-modal-body"></div>
            <div class="modal-footer media-modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-media-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
    <script>

	$(".btn-plus[data-target='#mediaModal']").click(function(event) {
			event.preventDefault(); 
		  var modalBody = $('<div id="mediaModalContent"></div>');
		  var modalForm = $('<form role="form" name="mediaModalForm" action="<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "addAsset", $lexicalEntry->id  ]); ?>" id="mediaModalForm" method="post"></form>'); 
		   var formGroup = $('<div class="form-group"></div>');
		   formGroup.append('<input type="hidden" name="asset_id" id="assets-0-asset-id" value="" />'); 
		   formGroup.append('<input type="hidden" name="foreign_key" id="assets-0-foreign-key" value="<?php echo $lexicalEntry->id; ?>" />'); 
		   formGroup.append('<input type="hidden" name="model" id="assets-0-model" value="Words" />'); 
		   formGroup.append('<input type="hidden" name="type" id="assets-0-type" value="WordMedia" />'); 
		   formGroup.append('<input type="hidden" name="active" id="assets-0-active" value="1" />'); 
		   formGroup.append('<img src="/img/default.png" id="assets-0-asset-idthumb" alt="picture" style="height: 100px;" onclick="BrowseServer(0, \'image\', \'assets-0-asset-id\')">');
		   formGroup.append('<button type="button" id="assets-0-imagebrowserbutton" onclick="BrowseServer(0, \'image\', \'assets-0-asset-id\')">File Browser</button>'); 
		   modalForm.append(formGroup); 
	  modalBody.append(modalForm);
	  $('.media-modal-body').html(modalBody);
	});
	$('.media-modal-footer .btn-media-save').click(function(e) {
		e.preventDefault();
		var form = $("#mediaModalForm");
		var formData = form.serialize();
		// send form with ajax
		$.ajax({
			type: "POST",
			url: form.attr('action'),
			datatype: 'ajax',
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
				$('#mediaModalContent').remove();
			   $('#mediaModal').modal('hide');
			}
		});
	});

 
	    <?php
		    //echo $updatechecksscript;
		    ?>
 $(document).ready(function() {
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
  $('.mediaapprove').change(function(event) {
		event.preventDefault();
		var thisid = $(this).data('id');
		var thisname = $(this).data('name');
		var thisimage = '/img/'+$(this).data('image');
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
					var aDropdown = $("#choosecoversound").msDropdown().data("dd");
					//$('#choosecoverimg').append('<option value="'+assetid+'" data-image="/img/'+thisimage+'">'+ thisname+'</option>');
					aDropdown.add({text:thisname, value:thisid, description:thisname, image:thisimage, className:'', title:thisname});
			}
			else if(thistype == 6)
			{ 
					var oDropdown = $("#choosecoverimg").msDropdown().data("dd");
					//$('#choosecoverimg').append('<option value="'+assetid+'" data-image="/img/'+thisimage+'">'+ thisname+'</option>');
					oDropdown.add({text:thisname, value:thisid, description:thisname, image:thisimage, className:'', title:thisname});
			}
		}
		approve_media( thisid, thisval, 'approvethisdiv'+thisid);
   });
  
 }); 
    </script>
</div>
