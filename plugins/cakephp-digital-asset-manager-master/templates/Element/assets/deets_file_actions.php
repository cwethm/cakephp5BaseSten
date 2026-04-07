
<div style='width: 100%; float:left; border: 2px solid #000; padding: 0px;' class='widget'>
          <?= $this->Form->postLink(__('&#xe872;<br>delete'), ['action' => 'delete', $dam->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dam->id)]) ?>
			<button id='deletethisbutton' style='float: left; width: 60px; margin:3px;'>
				<i class="material-icons">delete</i>
			</button>
			<button id='create-collection-link' style='float: left; width: 60px; margin:3px;'>
				<i class="material-icons">library_add</i>
			</button>
			<button id='share-selected-button' style='float: left; width: 60px; margin:3px;'>
			<i class="material-icons">share</i>
			</button>
</div>
