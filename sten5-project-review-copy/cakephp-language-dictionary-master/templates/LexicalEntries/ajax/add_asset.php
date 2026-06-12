<?php

					if(!EMPTY($attached->asset->image_asset))
					{
						$thumbpath = DS."img".DS.$this->Image->imageUrl( $attached->asset->image_asset, 
							'small',
							["extension"=>$attached->asset->image_asset->extension,  "alt" => $attached->asset['name'] ]
						);
					}
					elseif(!EMPTY($attached->asset->media_asset))
					{
					$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $attached->asset>media_asset['path']);
					$VwithoutExt = $withoutExt.'.cb7ab36c.webm';
					$addextarr = [4=>'png', 5=>'jpg'];
					$addext = $addextarr[$attached->asset->asset_type_id];
					$IwithoutExt = DS."img".DS.$withoutExt.'.d3fab463.'.$addext;
					$thumbpath = $IwithoutExt;
					}
					elseif(!EMPTY($attached->asset->file_asset))
					{
						$thumbpath = $this->Dam->damUrl( $attached->asset->file_asset, 
							'mediathumb'
						);
					}
	echo "<tr>"; 
	
	echo "<td style='width: 85px;'>"; 
	echo "<div id='preview".$attached->asset->id."' class='thumbsnd'>";

if(!EMPTY($thumbpath))
{
echo $this->Html->image( $thumbpath,
	[   "alt" => $attached['name'] ]
);
}
			if(!EMPTY($attached->asset->media_asset))
			{ ?> 
			<script>
				$( document ).ready(function() {
				getCoverSound(<?= $attached->asset->id; ?>, <?= $attached->asset->id; ?>);
				});
			</script>
			<?php
			} 
   
	echo "</div></td>";
	echo "<td style=''>";
	echo $attached['name'];
	echo "</td>";
	echo "<td style=''>";
	echo substr($attached['description'], 0, 75);
	echo "<div class='credit_accordion_div'>"; 
?>
<h3>credits</h3>
<div>
	<p>
		<dl> 
					<?php
						if(!EMPTY($attached->attributions))
						{
							$personlist = "";
							foreach($attached->attributions as $credit)
							{ 
								$personlist .= "<dt>".$credit->type.":</dt>";
								$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
							}
							echo $personlist;
						}
					?>  
		</dl>

			
	</p>
</div>


<?php
					echo "</div>";
				    echo "</td>";
		
			    // action menu IF you're admin
				    echo "<td>";
				    echo "<div class='btn-actions'>";

					if($attached['id'] != $attached->lexical_entry->coverimg && $attached['id'] != $attached->lexical_entry->coversound)
					{
						if($this->UserAuth->HP( 'LexicalEntries', 'save', 'LanguageDictionary')) 
						{
							echo "<div style='width: 50px;'>"; 
							echo $this->Form->checkbox('active', 
								array('label'=> false, 
									'class' => 'mediaapprove',
									'data-id' => $attached->id,
									'data-name' => $attached->name,
									'data-asset-type' => $attached->asset_type_id,
									'data-image' => $thumbpath,
									'value'=> $attached->active,
									'checked'=> $attached->active,
									'style'=>'width: 55px;'
								 )
							 );
							echo "<span id='approvethisdiv".$attached->id."'>&nbsp;</span>";
							echo "</div>"; 
						}
						if($this->UserAuth->HP( 'LexicalEntries', 'delete', 'LanguageDictionary')) 
						{
							echo $this->Form->postButton(__('🗑️Delete'), 
								[
									'plugin' => 'DigitalAssetManager', 
									'controller' => 'Attachments', 
									'action' => 'delete',  
									$attached->id
								], 
								[
									'confirm' => __('Are you sure you want to delete # {0}?', $attached->id), 
									'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;',
									'class' => 'btn',
									'data-target' => 'delete',
									'data-item-id' => $attached->id,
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
				    echo "<div id='savedpromote".$attached['id']."'></div>";
				    echo "</td>";
			
				    echo "</tr>";