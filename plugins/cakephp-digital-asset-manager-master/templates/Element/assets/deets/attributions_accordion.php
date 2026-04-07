<h3>credits</h3>
<div>
	<p>
		<table class="table table-sm"> 
			<thead>
				<tr>
					<th>type</th>
					<th>contributor</th>
				</tr>
			</thead>
			<tbody>
				<?php
					if(!EMPTY($asset->attributions))
					{
						foreach($asset->attributions as $credit)
						{
							echo "<tr>";
							echo "<td>".$credit->type."</td>"; 
							echo "<td>". $credit->contributor->name."</td>";  
							echo "</tr>";
						}
					} 
				?> 
			</tbody>
		</table>

		<?php echo $this->Form->create(null, [
				'id' => 'addCreditForm',
				'url' => ['controller' => 'attributions', 'action' => 'add']
			]);

			echo $this->Form->hidden('asset_id', ['value' => $asset->id]);
			echo $this->Form->control('contributor_id', ['options' => $contributors]);
			echo $this->Form->input('type', ['options'=>['performer'=>'performer','author'=>'author','speaker'=>'speaker','creator'=>'creator','appearing'=>'appearing']]);
			echo $this->Form->submit('add credit'); ?>

		<?= $this->Form->end() ?>
			
	</p>
</div>