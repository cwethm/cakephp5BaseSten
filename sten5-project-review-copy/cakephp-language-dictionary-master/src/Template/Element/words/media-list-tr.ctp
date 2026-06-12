<?php
					if(!EMPTY( $asset->asset->image_asset))
					{
						$thumbpath = DS."img".DS.$this->Image->imageUrl( $asset->asset->image_asset, 
							'small',
							[  "extension"=>$asset->image_asset->extension, "alt" => $asset->asset['name'] ]
						);
					}
					elseif(!EMPTY($asset->media_asset))
					{
					$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $asset->asset->media_asset['path']);
					$VwithoutExt = $withoutExt.'.cb7ab36c.webm';
					$addextarr = [4=>'png', 5=>'jpg'];
					$addext = $addextarr[$asset->asset->asset_type_id];
					$IwithoutExt = DS."img".DS.$withoutExt.'.d3fab463.'.$addext;
					$thumbpath = $IwithoutExt;
					}
					elseif(!EMPTY($asset->asset->file_asset))
					{
						$thumbpath = $this->Dam->damUrl( $asset->asset->file_asset, 
							'mediathumb'
						);
					}
				    echo "<tr>";
				    
				    
				    echo "<td style='width: 85px;'>"; 
					echo "<div id='preview".$asset->asset->id."' class='thumbsnd'>";

			if(!EMPTY($thumbpath))
			{
				echo $this->Html->image( $thumbpath,
					[  "extension"=>$asset->image_asset->extension, "alt" => $asset['name'] ]
				);
			}
							if(!EMPTY($asset->media_asset))
							{ ?> 
							<script>
								$( document ).ready(function() {
								getCoverSound(<?= $asset->asset->id; ?>, <?= $asset->asset->id; ?>);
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
?>
<h3>credits</h3>
<div>
	<p>
		<dl> 
					<?php
						if(!EMPTY($row->asset->attributions))
						{
							$personlist = "";
							foreach($row->attributions as $credit)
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

					if($row->asset['id'] != $word->coverimg && $row->asset['id'] != $word->coversound)
					{
						if ($this->AuthLink->isAuthorized('/LexicalEntries/save')) 
						{
							echo "<div style='width: 50px;'>"; 
							echo $this->Form->checkbox('active', 
								array('label'=> false, 
									'class' => 'mediaapprove',
									'data-id' => $row->asset->id,
									'data-name' => $row->asset->name,
									'data-asset-type' => $row->asset->asset_type_id,
									'data-image' => $thumbpath,
									'value'=> $row->active,
									'checked'=> $row->active,
									'style'=>'width: 55px;'
								 )
							 );
							echo "<span id='approvethisdiv".$row->id."'>&nbsp;</span>";
							echo "</div>"; 
						}
						if($this->AuthLink->isAuthorized('/language-dictionary/Words/delete'))
						{
							echo $this->Form->postButton(__('🗑️Delete'), 
								[
									'plugin' => 'DigitalAssetManager', 
									'controller' => 'Attachments', 
									'action' => 'delete',  
									$asset->id
								], 
								[
									'confirm' => __('Are you sure you want to delete # {0}?', $asset->id), 
									'style' => 'float:right;margin:7px;padding:3px;clear:right;font-size:13px;'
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