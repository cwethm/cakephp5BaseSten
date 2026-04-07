<h3>credits</h3>
<div>
	<p>
		<dl> 
					<?php
						if(!EMPTY($row->performers))
						{
							echo "<dt>performers:</dt>";
							$personlist = "";
							foreach($row->performers as $credit)
							{ 
								$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
							}
							echo $personlist;
						}
					?> 
					<?php
						if(!EMPTY($row->authors))
						{
							echo "<dt>authors:</dt>";
							$personlist = "";
							foreach($row->authors as $credit)
							{ 
								$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
							}
							echo $personlist;
						}
					?> 
					<?php
						if(!EMPTY($row->speakers))
						{
							echo "<dt>speakers:</dt>";
							$personlist = "";
							foreach($row->speakers as $credit)
							{ 
								$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
							}
							echo $personlist;
						}
					?> 
					<?php
						if(!EMPTY($row->creators))
						{
							echo "<dt>creators:</dt>";
							$personlist = "";
							foreach($row->creators as $credit)
							{ 
								$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
							}
							echo $personlist;
						}
					?> 
					<?php
						if(!EMPTY($row->appearances))
						{
							echo "<dt>appearances:</dt>";
							$personlist = "";
							foreach($row->appearances as $credit)
							{ 
								$personlist .= "<dd>". $credit->contributor->name."</dd>"; 
							}
							echo $personlist;
						}
					?> 
		</dl>

		<?php echo $this->Form->create(null, [
				'id' => 'addCreditForm',
				'url' => ['controller' => 'attributions', 'action' => 'add']
			]);

			echo $this->Form->hidden('asset_id', ['value' => $row->id]);
			echo $this->Form->control('contributor_id', ['options' => $contributors]);
			echo $this->Form->input('type', ['options'=>['performer'=>'performer','author'=>'author','speaker'=>'speaker','creator'=>'creator','appearing'=>'appearing']]);
			echo $this->Form->submit('add credit'); ?>

		<?= $this->Form->end() ?>
			
	</p>
</div>