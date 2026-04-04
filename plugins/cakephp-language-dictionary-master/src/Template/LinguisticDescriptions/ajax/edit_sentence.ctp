<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $linguisticDescription
 */
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
?>
<?php // echo $linguisticDescription->value; ?>
<tr data-item-id="<?php echo $linguisticDescription->id; ?>"> 
	<td style="display:none;" class="bseditable" data-field="sentence-usage" data-item-id="<?php echo $linguisticDescription->id; ?>" data-field-val="1">1</td>
	<td style="text-align:center;width:42px;font-size:smaller;" class="bseditable" data-field="sample_sentence_id" data-item-id="<?php echo $linguisticDescription->id; ?>"><?php echo $linguisticDescription->id; ?></td>
	<td style="text-align:center;" class="bseditable" data-field="sample_sentence_value" data-item-id="<?php echo $linguisticDescription->id; ?>"><?= h($linguisticDescription->value) ?></td>
				<?php
					echo "<td>";					
					echo "<div id='previewrec".$linguisticDescription->id."' data-id='".$linguisticDescription->id."' class='thumbrec'>";
					echo "</div>";
					if(!EMPTY($linguisticDescription->sounds) && count($linguisticDescription->sounds)>0)
					{
						if(!EMPTY($linguisticDescription->sounds[0]['id']))
						{ ?> 
						<script>
							$( document ).ready(function() {
							getCoverSound(<?= $linguisticDescription->sounds[0]['id']; ?>, "previewrec<?= $linguisticDescription->id ?>");
							});
						</script>
						<?php
						}
						echo $linguisticDescription->sounds[0]['name']."<br>";
					}
					if ($this->AuthLink->isAuthorized( ['controller' => 'LinguisticDescriptions' , 'action' => 'save'] )) 
					{
						/** /
						echo "<select class='SentenceAttachRecoding' data-sentence-id='".$linguisticDescription->id."'>";
						echo "<option>choose recording file</option>";
						echo "</select>"; 
						/**/
						$soundselectoptions = [
								'empty'=>'select audio recording.',
								'class'=>'SentenceAttachRecoding'
							];
						$soundid = null;
						if(!EMPTY($linguisticDescription->sounds[0]['_joinData']['id']))
						{
							$soundselectoptions['value']=$linguisticDescription->sounds[0]['id'];
							$soundid = $linguisticDescription->sounds[0]['_joinData']['id'];
						}
						echo $this->Form->create('addAsset', ['url'=> [ "controller" => "LexicalEntries", "action" => "addRecAsset", $soundid  ], 'data-id'=>$linguisticDescription->id]);
						echo $this->Form->select(
								'asset_id',
								$soundlist,
								$soundselectoptions
							);
						echo $this->Form->control('foreign_key', ['type'=>'hidden', 'value'=>$linguisticDescription->id]);
						echo $this->Form->control('model', ['type'=>'hidden', 'value'=>'LinguisticDescriptions']);
						echo $this->Form->control('type', ['type'=>'hidden', 'value'=>'LDpropertyAttachments']);
						echo $this->Form->end();
					}
					echo "</td>";
				?>
	<td style="text-align:center;padding:0px;">
		<?php
			if($this->UserAuth->HP( 'LinguisticDescriptions', 'edit')) 
			{?>  
			<div class="actions">
			  <div class="btn-group">
				<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
				   <?= __('⚙') ?>
				</button>
					<div class="dropdown-menu">
					<?= $this->Html->link(__('Delete'), ['controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $linguisticDescription->id], ['class'=>'btn-added-sentence-delete dropdown-item', 'data-target'=>'delete', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']) ?>
					<?= $this->Form->button('i:pen', ['class'=>'btn btn-success btn-edit dropdown-item', 'data-toggle'=>'modal', 'data-target'=>'#myModal', 'data-item-id'=>$linguisticDescription->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$linguisticDescription->id, 'data-appendtable'=>'#appendSentenceModal', 'data-updaterow'=>'.bseditable[data-field=sample_sentence_value][data-item-id='.$linguisticDescription->id.']', 'data-updateaction'=>'update']) ?>
					</div>
			  </div>
			</div>
			<?php
			}
		?> 
	</td>
</tr>
<script>
	$(document).ready(function() {
		$(".btn-added-sentence-delete[data-target='delete'][data-item-id=<?php echo $linguisticDescription->id; ?>]").one('click', function(event) {
			event.preventDefault(); 
			if(confirm('Are you sure you want to delete #'+$(this).data('item-id')+'?'))
			{
				deleteItem(this);
			}
			else
			{
				return false;
			}
		});
		$(".btn-edit[data-target='#myModal'][data-item-id='<?php echo $linguisticDescription->id; ?>']").one('click', function(e) {
				e.preventDefault();
				
				var thisrow = $(this);
				var urlTarget = $(thisrow).data('action-url');
			   var columnHeadings = $('#appendSentenceModal').find("thead tr th.bseditable").map(function() {
						 return $(this).text();
					  }).get();
			   var columnFieldNames = $('#appendSentenceModal').find("thead tr th.bseditable").map(function() {
				   if($(this).data('field-name'))
				   {
						 return $(this).data('field-name');
				   }
				   else
				   {
						 return $(this).text();
				   }
					  }).get();
			   var columnFieldType = $('#appendSentenceModal').find("thead tr th.bseditable").map(function() {
				   if($(this).data('field-type'))
				   {
						 return $(this).data('field-type');
				   }
				   else
				   {
					   return 'text';
				   }
					  }).get();
			   var columnFieldPairMaster = $(this).closest('tr').find("td.bseditable").map(function() {
				   if($(this).data('field-pair-master'))
				   {
						 return $(this).data('field-pair-master');
				   }
				   else
				   {
					   return 0;
				   }
					  }).get();
			   //columnHeadings.pop();
			   var columnValues = $(this).closest('tr').find('td.bseditable').map(function() {
				   if($(this).data('field-val'))
				   {
						 return $(this).data('field-val');
				   }
				   else
				   {
					   return $(this).text();
				   }
			   }).get();
			   var columnShowVals = $(this).closest('tr').find('td.bseditable').map(function() {
				   if($(this).data('field-show-val'))
				   {
						 return $(this).data('field-show-val');
				   }
				   else
				   {
					   return $(this).text();
				   }
			   }).get();
		  var modalBody = $('<div id="modalContent"></div>');
		  var modalForm = $('<form role="form" name="modalForm" action="'+urlTarget+'" method="post" data-updateaction="'+$(thisrow).data('updateaction')+'" data-appendtable="'+$(thisrow).data('appendtable')+'" data-item-id="'+$(thisrow).data('item-id')+'"></form>');
		  var formGroup = $('<div class="form-group"></div>');
		  $.each(columnHeadings, function(i, columnHeader) {
			   formGroup.append('<label for="'+columnFieldNames[i]+'">'+columnHeader+'</label>');
			   switch(columnFieldType[i])
			   {
				   case 'hidden':
					var inputfield = '<input type="hidden" class="form-control" name="sentence-usage" class="" value="1" />';
					formGroup.append(inputfield); 
					break;
				   case 'text':
					var inputfield = '<input class="form-control" name="'+columnFieldNames[i]+'" class="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" />';
					formGroup.append(inputfield); 
					break;
				   case 'readonly':
					var inputfield = '<input type="hidden" class="form-control" name="'+columnFieldNames[i]+'" class="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" readonly="readonly" />';
					inputfield += '<h4>'+columnShowVals[i]+'</h4>';
					formGroup.append(inputfield); 
					break;
				   case 'select':
					var inputfield = '<select class="form-control '+$(thisrow).data('item-id')+columnFieldNames[i]+'" name="'+columnFieldNames[i]+'" /></select>';
					formGroup.append(inputfield);
					$('.'+$(thisrow).data('item-id')+columnFieldNames[i]).empty();
					$.get( '<?php echo $this->Url->build([ "controller" => "LexicalEntries", "action" => "getValueSet" ]); ?>/'+columnFieldPairMaster[i]+'/'+columnValues[i], function( data ) {
					  $('.'+$(thisrow).data('item-id')+columnFieldNames[i]).append( data ); 
					});	
					break;
				   case 'default':
					var inputfield = '<input class="form-control" name="'+columnFieldNames[i]+'" id="'+columnFieldNames[i]+i+'" value="'+columnValues[i]+'" />';
					formGroup.append(inputfield); 
			   }
		  });
		   modalForm.append(formGroup);
		  modalBody.append(modalForm);
		  $('.modal-body').html(modalBody);
		  /**/
		});
	});
</script>