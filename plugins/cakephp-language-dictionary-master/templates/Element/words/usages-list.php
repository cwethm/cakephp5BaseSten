<div class="card bg-primary mt-3" id="updateUsagesIndex">
 
  <div class="card-header text-white py-0">
	<div class="row">
		<div class="col col-8 col-lg-8">
		<h5>Example Sentences</h5>
		</div>
		<div class="col col-2 col-lg-2"><?php
	echo $this->Form->button('i:plus', ['class'=>'btn btn-success btn-plus-sentence', 'data-bs-target'=>'#mySampleSentenceModal', 'data-bs-toggle'=>'modal', 'data-lexical-entry-id'=>$lexicalEntry->id, 'data-appendtable'=>'appendSentenceModal', 'data-updateaction'=>'addnew']);
?>
		</div>
		<div class="col col-2 col-lg-2">
			<div class="wordsaveddiv">&nbsp;</div>
		</div>
	</div>
  </div>
  <div class="card-body p-2"> 
   <div class="bg-light"> 
	<table class="table table-bordered table-striped sentence-list-table table-sm table-responsive" data-modal-target="#mySampleSentenceModal" id="appendSentenceModal" data-table-model="/LinguisticDescriptions/edit">
		<thead class="usagethead">
			<tr>
				<th class="bseditable" style="display:none;" data-field-name="sentence-usage" data-field-type="hidden"></th> 
				<th class="bseditable" style="width:42px;font-size:smaller;" data-field-name="LinguisticDescriptions[id]" data-field-type="readonly">id</th> 
				<th class="bseditable" data-field-name="LinguisticDescriptions[value]">sample sentence</th>
				<th class="">sample recording</th>
				<th class="" style="width:81px;">⚙</th>
			</tr>
		</thead>
		<tbody>
			<?php /**/
			foreach ($lexicalEntry->sample_sentences as $sentence): ?>
			<tr data-item-id="<?php echo $sentence->id; ?>">
				<td style="display:none;" class="bseditable" data-field="sentence-usage" data-item-id="<?php echo $sentence->id; ?>" data-field-val="1">1</td>
				<td style="text-align:center;width:42px;font-size:smaller;" class="bseditable" data-field="sample_sentence_id" data-item-id="<?php echo $sentence->id; ?>"><?php echo $sentence->id; ?></td>
				<td style="text-align:center;" class="bseditable" data-field="sample_sentence_value" data-item-id="<?php echo $sentence->id; ?>"><?= h($sentence->value) ?></td>
				<?php
					echo "<td>";					
					echo "<div id='previewrec".$sentence->id."' data-id='".$sentence->id."' class='thumbrec'>";
					echo "</div>";
					if(!EMPTY($sentence->sounds) && count($sentence->sounds)>0)
					{
						if(!EMPTY($sentence->sounds[0]['id']))
						{ ?> 
						<script>
							$( document ).ready(function() {
							getCoverSound(<?= $sentence->sounds[0]['id']; ?>, "previewrec<?= $sentence->id ?>");
							});
						</script>
						<?php
						}
						echo $sentence->sounds[0]['name']."<br>";
					}
					if ($this->AuthLink->isAuthorized( ['controller' => 'LinguisticDescriptions' , 'action' => 'save'] )) 
					{
						/** /
						echo "<select class='SentenceAttachRecoding' data-sentence-id='".$sentence->id."'>";
						echo "<option>choose recording file</option>";
						echo "</select>"; 
						/**/
						$soundselectoptions = [
								'empty'=>'select audio recording.',
								'class'=>'SentenceAttachRecoding'
							];
						$soundid = null;
						if(!EMPTY($sentence->sounds[0]['_joinData']['id']))
						{
							$soundselectoptions['value']=$sentence->sounds[0]['id'];
							$soundid = $sentence->sounds[0]['_joinData']['id'];
						}
						echo $this->Form->create('addAsset', ['url'=> [ "controller" => "LexicalEntries", "action" => "addRecAsset", $soundid  ], 'data-id'=>$sentence->id]);
						echo $this->Form->select(
								'asset_id',
								$soundlist,
								$soundselectoptions
							);
						echo $this->Form->control('foreign_key', ['type'=>'hidden', 'value'=>$sentence->id, 'id'=>'ldattach-foreign_key-'.$sentence->id]);
						echo $this->Form->control('model', ['type'=>'hidden', 'value'=>'LinguisticDescriptions', 'id'=>'ldattach-value-'.$sentence->id]);
						echo $this->Form->control('type', ['type'=>'hidden', 'value'=>'LDpropertyAttachments', 'id'=>'ldattach-type-'.$sentence->id]);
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
							<button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
							   <?= __('⚙') ?>
							</button>
								<div class="dropdown-menu">
								<?= $this->Html->link(__('Delete'), ['controller' => 'LinguisticDescriptions', 'action' => 'ajax-delete', $sentence->id], ['class'=>'btn-sentence-delete dropdown-item', 'data-target'=>'delete', 'data-item-id'=>$sentence->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions']) ?>
								<?= $this->Form->button('i:pen', ['class'=>'btn btn-success btn-edit-sentence dropdown-item', 'data-bs-toggle'=>'modal', 'data-bs-target'=>'#mySampleSentenceModal', 'data-item-id'=>$sentence->id, 'data-table-name'=>'language-dictionary/linguistic-descriptions/edit', 'data-action-url'=>'/language-dictionary/linguistic-descriptions/edit/'.$sentence->id, 'data-appendtable'=>'appendSentenceModal', 'data-updaterow'=>'.bseditable[data-field=sample_sentence_value][data-item-id='.$sentence->id.']', 'data-updateaction'=>'update']) ?>
								</div>
						  </div>
						</div>
						<?php
						}
					?> 
				</td>
			</tr>
			<?php endforeach; 
			/**/
			?> 
		</tbody>
	  </table>
	</div>
   </div>
</div> 
<!-- The Modal -->
<div class="modal fade" id="mySampleSentenceModal" tabindex="-1" role="dialog" aria-labelledby="mySampleSentenceModalLabel"
aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content"></div>
    </div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-light col">  
                 <h4 class="modal-title text-start" id="mySampleSentenceModalLabel">Modal title</h4>
                 <button type="button" class="btn-close float-end bg-danger" data-bs-dismiss="modal"></button>

            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-exemplar-save">Save changes</button>
            </div>
        </div>
    </div>
</div>
<!-- end of sample sentence modal -->
<script>  
$(document).ready(function() {
		$(document).on('click', ".btn-sentence-delete[data-target='delete']", function(event) {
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
	$(document).on("change", '.SentenceAttachRecoding', function(e) {
		e.preventDefault();
		var form = $(this).closest('form');
		var previd = $(form).data('id');
		var formData = form.serialize();
		// send form with ajax
		$.ajax({
			type: "POST",
			url: form.attr('action'),
			datatype: 'html',
			data: formData,
			error: function( xhr )
			{
				$('#previewrec'+previd).html('<div style="color:red;">x'+xhr.msg+'</div>');
			},
			success: function( data )
			{
				$('#previewrec'+previd).html('<div style="color:green;">saved</div>');
			   $('#previewrec'+previd).html(data.filename);
				//$('#').prepend(data);
			},
			complete: function()
			{
			}
		});
	}); 
	  
	$(document).on("click", ".btn-plus-sentence[data-bs-target='#mySampleSentenceModal']", function(event) {
			event.preventDefault(); 
		var thisbtn = $(this);
		  var modalBody = $('<div id="modalContent"></div>');
		  var modalForm = $('<form role="form" name="modalForm" action="/language-dictionary/linguistic-descriptions/add" method="post" data-updateaction="addnew" data-appendtable="'+thisbtn.data('appendtable')+'"></form>');

		   var formGroup = $('<div class="form-group"></div>');
		   formGroup.append('<input type="hidden" name="sentence-usage" value="1" />'); 
		   formGroup.append('<input type="hidden" name="LinguisticDescriptions[lexical_entry_id]" value="'+thisbtn.data('lexical-entry-id')+'"'); 
		   formGroup.append('<input type="hidden" name="LinguisticDescriptions[lemon_attribute_id]" value="22" />'); 
		   formGroup.append('<label for="LinguisticDescriptions[value]">Sample Sentence</label>');
		   formGroup.append('<input class="form-control" name="LinguisticDescriptions[value]" value="" />'); 
		   modalForm.append(formGroup); 
	  modalBody.append(modalForm);
	  $('.modal-body').html(modalBody);
	});
});
</script>
<?php
/** /
	<table class="table table-striped table-bordered table-condensed table-hover">
		<tr> 
			<th class="psorting"><?php echo $this->Paginator->sort('SampleSentences.name', __('Example Sentence'));?></th> 
			<?php
				if($this->UserAuth->HP( 'Words', 'edit')) 
				{?>  
			<th class="actions"><?= __('⚙') ?></th>
				<?php
				}
			?>
		</tr>
		<?php foreach ($lexicalEntry->sample_sentences as $sentence): ?>
		<tr> 
			<td data-entry-id="<?php echo $sentence->_joinData->id; ?>"><?= h($sentence->name) ?></td> 
			<?php
				if($this->UserAuth->HP( 'Words', 'edit')) 
				{?>  
					<td class="actions"> 
						<?= $this->Html->link(__('Edit'), ['controller' => 'LexicalEntries', 'action' => 'edit', $sentence->_joinData->id]) ?>
					</td>
			<?php
				}
			?>
		</tr>  
		<?php endforeach; ?>
	</table>
/**/
?>