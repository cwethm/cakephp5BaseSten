<div class="row">
	<div class="words view col-lg-8 col-12 columns content">
		<h3><?= __('Words') ?></h3>
		<div class="paginator">
			<ul class="pagination">
				<?= $this->Paginator->first('<< ' . __('first')) ?>
				<?= $this->Paginator->prev('< ' . __('previous')) ?>
				<?= $this->Paginator->numbers() ?>
				<?= $this->Paginator->next(__('next') . ' >') ?>
				<?= $this->Paginator->last(__('last') . ' >>') ?>
			</ul>
			<p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
		</div>
		<div class="container-fluid m-0 p-0">
			
			<table class="table table-bordered table-condensed table-hover table-sm" id="lexical-entry-list-table" style="">
				<thead>
				<tr class="d-flex">
					<th class="psorting col-2"><?php echo  __('cover media'); ?></th>
					<th class="psorting col-4 col-lg-4"><?php echo $this->Paginator->sort('Words.canonical_form', __('Canonical Form'));?></th>
					<th class="psorting col"><?php echo $this->Paginator->sort('Words.translateable_as', __('Translated Form'));?></th>
					<?php
						if($this->UserAuth->HP( 'Words', 'edit')) 
						{?> 
					<th class="psorting d-none d-lg-table-cell col-lg-1"><?php echo $this->Paginator->sort('Words.created', __('created Date'));?></th>
					<th class="psorting d-none d-lg-table-cell col-lg-1"><?php echo $this->Paginator->sort('Words.modified', __('modified Date'));?></th> 
					<th class="actions col-1"><?= __('⚙') ?></th>
						<?php
						}
					?>
				</tr>
				</thead>
				<tbody>
				<?php
					foreach($words as $word)
					{
					?>	 
						<tr class="d-flex">
						<td class="col-2">id : <?= h($word->id) ?> <br> <span class="<?php if($word->coverimg==$word->lexical_entry->sense->coverimg){echo 'bg-success';}else{echo 'bg-danger';} ?>">img : <?= h($word->coverimg) ?> = <?= h($word->lexical_entry->sense->coverimg) ?> </span> <br><span class="<?php if($word->coversound==$word->lexical_entry->sense->coversnd){echo 'bg-success';}else{echo 'bg-danger';} ?>">snd : <?= h($word->coversound) ?> = <?= h($word->lexical_entry->sense->coversnd) ?></span></td> 
						<td class="col-4 col-lg-4">
						<?php
						if(!EMPTY($word->canonical_synonym->synonym) && $word->canonical_form == $word->canonical_synonym->synonym)
						{
							if($word->canonical_form == $word->lexical_entry->name)
							{
								echo "<span class='bg-success'>";
							}
							else
							{
								echo "<span class='bg-warning'>";
							}
						}
						elseif($word->canonical_form == $word->lexical_entry->name)
						{
							echo "<span class='bg-warning'>";
						}
						else
						{
							echo "<span class='bg-danger'>";
						}
						?><?= $word->canonical_form ?><br>
						<?php

						if(!EMPTY($word->canonical_synonym->synonym))
						{
							h($word->canonical_synonym->synonym);
						}
						?><br>
						<?= $word->lexical_entry->name ?>
						</span>
						</td>
						<td class="col">
						
						<?php
						if(!EMPTY($word->translateable_as_synonym->synonym) && $word->translateable_as == $word->translateable_as_synonym->synonym)
						{
							if($word->translateable_as == $word->lexical_entry->translated)
							{
								echo "<span class='bg-success'>";
							}
							else
							{
								echo "<span class='bg-warning'>";
							}
						}
						elseif($word->translateable_as == $word->lexical_entry->translated)
						{
							echo "<span class='bg-warning'>";
						}
						else
						{
							echo "<span class='bg-danger'>";
						}
						?>
						<?= h($word->translateable_as) ?><br>
						<?php
						if(!EMPTY($word->translateable_as_synonym->synonym))
						{
							h($word->translateable_as_synonym->synonym); 
						}?><br>
						<?= h($word->lexical_entry->translated) ?>
						</span> 
						</td> 
					<?php
						if($this->UserAuth->HP( 'Words', 'edit')) 
						{?> 
							<td class="d-none d-lg-table-cell col-lg-1"><?= h($word->created) ?></td>
							<td class="d-none d-lg-table-cell col-lg-1"><?= h($word->modified) ?></td>
							<td class="actions col-1">
							  <div class="btn-group">
								<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
								   <span class="d-none d-lg-inline"><?= __('⚙') ?></span>
								</button>
									<div class="dropdown-menu">
							<?= $this->Form->postLink(__('view'), ['controller' => 'Words', 'action' => 'view', $word->id], [ 'class'=>'actionlink dropdown-item', 'escape'=>false]) ?>
									</div>
								</div>
							</td>
						<?php
						}
						?>
						</tr>
						<tr class="d-flex">
							<td class="col" colspan="7">
								<div class="d-flex">
									<div class="col-4 col-lg-4" style="word-wrap:break-word;word-break: break-all;" > 
										
									<?php
										echo "<div id='tertviewaccordion'>";
										if(!EMPTY($word->tertiary_synonyms))
										{
											echo "<h3>tertiary_synonyms</h3>";
											foreach($word->tertiary_synonyms as $tert)
											{
												echo "<h5 style='font-weight:black;'>";
												echo $tert->language_id.":</h5>";
												echo "<div><p>";
												echo $tert->synonym;
												echo "</p></div>";
											}
										}
										if(!EMPTY($word->flex_forms))
										{
												echo "<h3 style='font-weight:black;'>flex_forms</h3>";
											foreach($word->flex_forms as $tert)
											{
												echo "<h5>".$tert->flex_key.":</h5>";
												echo "<div><p>";
												echo $tert->flex_key.'-'.$tert->flex_value;
												echo "</p></div>";
											}
										}
										if(!EMPTY($word->lexical_entry->forms)&& count($word->lexical_entry->forms)>=3)
										{
												echo "<h3 style='font-weight:black;'>lexical_entry forms</h3>";
											foreach($word->lexical_entry->forms as $tert)
											{
												if($tert->form_type !='canonical' && $tert->form_type !='translateable_as')
												{
												echo "<h5>".$tert->form_type.":</h5>";
												echo "<div><p>";
												echo $tert->written_representation;
												echo "</p></div>";
												}
											}
										}
										echo "</div>";
									?>
									</div>
									<div class="col-4 col-lg-4" style="word-wrap:break-word;word-break: break-all;"> 

										<?php
											echo "<div id='flex_fieldsviewaccordion'>";
											if(!EMPTY($word->FlexTraFields))
											{
												echo "<h3>flextraFields</h3>";
												foreach($word->FlexTraFields as $ffield)
												{
													echo "<h5 style='font-weight:black;'>".$ffield->flex_key;
													echo ":</h5>";
													echo "<div><p>";
													echo $ffield->flex_value;
													echo "</p></div>";
												}
											}
											if(!EMPTY($word->lexical_entry->linguistic_descriptions))
											{
												echo "<h3>linguistic_descriptions</h3>";
												foreach($word->lexical_entry->linguistic_descriptions as $ffield)
												{
													echo "<h5 style='font-weight:black;'>".$ffield->lemon_attribute->name;
													echo ":</h5>";
													echo "<div><p>";
													echo $ffield->value;
													echo "</p></div>";
												}
											}
											if(!EMPTY($word->example_sentences))
											{
												echo "<h3>word example_sentences</h3>";
												foreach($word->example_sentences as $ffield)
												{
													echo "<h5 style='font-weight:black;'>".$ffield->flex_key;
													echo ":</h5>";
													echo "<div><p>";
													echo $ffield->flex_value;
													echo "</p></div>";
												}
											}
											if(!EMPTY($word->lexical_entry->sample_sentences))
											{
												echo "<h3>lexical_entry sample_sentences</h3>";
												foreach($word->lexical_entry->sample_sentences as $ffield)
												{
													echo "<h5 style='font-weight:black;'>".$ffield->lemon_attribute->name;
													echo ":</h5>";
													echo "<div><p>";
													echo $ffield->value;
													echo "</p></div>";
												}
											}
											echo "</div>";
										?>
									</div>
									<div class="col" style="word-wrap:break-word;word-break: break-all;">

									<?php
										echo "<div id='assetsviewaccordion'>";
										if(!EMPTY($word->attachments))
										{
											echo "<h3>Words.Attachments</h3>";
											foreach($word->attachments as $ass)
											{
												echo "<h5 style='font-weight:black;'>".$ass->asset->name;
												echo ":</h5>";
												echo "<div><p>";
												echo "<ul>";
												echo "<li>asset_id : ".$ass->asset_id."</li>";
												echo "<li>asset_type : ".$ass->asset->asset_type->name."</li>";
												if($ass->asset->asset_type_id==6 && !EMPTY($ass->asset->image_asset->filename))
												{	
													echo "<li>filename : ".$ass->asset->image_asset->filename."</li>";
												}
												if($ass->asset->asset_type_id==4 && !EMPTY($ass->asset->media_asset->filename))
												{	
													echo "<li>filename : ".$ass->asset->media_asset->filename."</li>";
												}
												
												echo "</p></div>";
											}
										}
										if(!EMPTY($word->lexical_entry->attachments))
										{
											echo "<h3>LexicalEntry.Attachments</h3>";
											foreach($word->lexical_entry->attachments as $ass)
											{
												echo "<h5 style='font-weight:black;'>".$ass->asset->name;
												echo ":</h5>";
												echo "<div><p>";
												echo "<ul>";
												echo "<li>asset_id : ".$ass->asset_id."</li>";
												echo "<li>asset_type : ".$ass->asset->asset_type->name."</li>";
												if($ass->asset->asset_type_id==6 && !EMPTY($ass->asset->image_asset->filename))
												{	
													echo "<li>filename : ".$ass->asset->image_asset->filename."</li>";
												}
												if($ass->asset->asset_type_id==4 && !EMPTY($ass->asset->media_asset->filename))
												{	
													echo "<li>filename : ".$ass->asset->media_asset->filename."</li>";
												}
												
												echo "</p></div>";
											}
										}
										echo "</div>";
									?>
</div>
								</div>
							</td>
						</tr>
					<?php
					}
				?>
				</tbody>
			</table>
			
		<div class="paginator">
			<ul class="pagination">
				<?= $this->Paginator->first('<< ' . __('first')) ?>
				<?= $this->Paginator->prev('< ' . __('previous')) ?>
				<?= $this->Paginator->numbers() ?>
				<?= $this->Paginator->next(__('next') . ' >') ?>
				<?= $this->Paginator->last(__('last') . ' >>') ?>
			</ul>
			<p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
		</div>
		</div>
	</div>
	<nav class="col-lg-4 col-12 columns" id="actions-sidebar">
		<ul class="side-nav">
			<li class="heading"><?= __('Actions') ?></li>
			<li><?= $this->Html->link(__('New Word'), ['controller' => 'LexicalEntries', 'action' => 'add']) ?></li>
			<li><?= $this->Html->link(__('List Dictionaries'), ['controller' => 'Dictionaries', 'action' => 'index']) ?></li>
			<li><?= $this->Html->link(__('New Dictionary'), ['controller' => 'Dictionaries', 'action' => 'add']) ?></li>
		</ul>
	</nav>
</div>