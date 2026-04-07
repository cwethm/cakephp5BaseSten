<div style='float:left; margin: 5px; border: 2px solid #000;'>
  <table>
     <tr class="pagesortfield">
       <td><h4>sort by: </h4></td>
       <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('id') ?></td>
       <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('name') ?></td>
       <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('asset_type_id') ?></td>
       <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('created') ?></td>
       <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('modified') ?></td>
       <td>
       	<button type="button" class="btn btn-primary btn-sm" id='refreshthisfolderbutton' style='margin-left: 7px;'>
	 	 		<i class="material-icons">autorenew</i>
	  		</button>
	  </td>
	  <td style='padding: 5px;'>
	  </td>
	  <td style='padding: 5px;'>
			<ul class="pagination" style="margin: 0px;">
				<?= $this->Paginator->prev('<i class="fa fa-arrow-left"></i>', ['escape' => false]) ?>
			</ul>
		</td>
		<td style='padding: 4px 12px;'>
			<?= $this->Paginator->counter(['format' => __('Page<br>{{page}} of{{pages}}')]) ?>
		</td>
		<td>
			<ul class="pagination" style="margin: 0px;">
				<?= $this->Paginator->next('<i class="fa fa-arrow-right"></i>', ['escape' => false]) ?>
			</ul>
		</td>
     </tr>
	</table>
</div>
