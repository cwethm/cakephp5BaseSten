<div style='height: 55px;width:100%;margin-bottom:10px;'>
	<div style='float:left; height: 50px; margin: 5px; border: 2px solid #000; padding:  10px 5px;'>
		<span style='font-size: 18px;'>view:</span>

		 <a id='iconviewbutton'>
			 <i class="fa fa-th-large"></i>
		  </a>
		 <a id='smiconviewbutton'>
			 <i class="fa fa-th"></i>
		  </a>
			<a id='listviewbutton'>
			 <i class="fa fa-th-list"></i>
		  </a>
			<a id='expandviewbutton'>
			 <i class="fa fa-expand"></i>
		  </a>
	</div>
	<div style='float:left; margin: 5px; border: 2px solid #000;'>
	  <table>
		  <tr class="pagesortfield">
		    <td><h4>sort by: </h4></td>
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('id') ?></td>
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('name') ?></td>
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('type') ?></td>
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('created') ?></td>
		    <td scope="col" style='padding: 5px;'><?= $this->Paginator->sort('modified') ?></td>
		    <td>

		  	<a id='refreshthisfolderbutton'>
			 <i class="fa fa-refresh"></i>
		  </a>
		    <?php
			/** / ?>
			<a id='searchpanebutton'>
			 <i class="fa fa-search"></i>
			</a>
			<?php
			/**/
		   ?>
		  </td>
		  <td style='padding: 5px;'>
		  </td>
		  <td style='padding: 5px;'>
				<ul class="pagination" style="margin: 0px;">
					<?= $this->Paginator->first(__('First')) ?>
					<?= $this->Paginator->prev('<i class="fa fa-arrow-left"></i>', ['escape' => false]) ?>
				</ul>
			</td>
			<td>
				<ul class="pagination" style="margin: 0px;">
					<?= $this->Paginator->next('<i class="fa fa-arrow-right"></i>', ['escape' => false]) ?>
					<?= $this->Paginator->last(__('Last')) ?>
				</ul>
			</td>
		  <td style="width:50px;">
		  	<?php echo $this->Form->input('multi', ['id' => 'multicheckchecker', 'label' => false, 'type' => 'checkbox', 'style' => 'margin:-15px 15px 15px 15px;']); ?>
		  </td>
		  <td>
		  	<?php echo $this->Form->input('<span>select all</span>', ['id' => 'multiallselector', 'label' => false, 'type' => 'button', 'style' => 'padding:3px;display:none;' ], false); ?>
		  </td>
		  </tr>
		</table>
	</div>
	<script>
	
	     
        
        
	function SelectSelectableElement (selectableContainer, elementsToSelect)
	{
		// add unselecting class to all elements in the styleboard canvas except the ones to select
		$(".ui-selected", selectableContainer).not(elementsToSelect).removeClass("ui-selected").addClass("ui-unselecting");
		
		// add ui-selecting class to the elements to select
		$(elementsToSelect).not(".ui-selected").addClass("ui-selected");
		
		var result = $( "#select-result" ).empty();
		    $( ".ui-selected" ).each(function() {
		      var index = $( this ).data('assetid');
		      result.append( " #" + ( index + 1 ) );
		    });
	}
	
	function DeSelectSelectableElement (selectableContainer, elementsToSelect)
	{
		// add unselecting class to all elements in the styleboard canvas except the ones to select
		$(".ui-selected", selectableContainer).not(elementsToSelect).removeClass("ui-selected").addClass("ui-unselecting");
		
		// add ui-selecting class to the elements to select
		$(elementsToSelect).removeClass("ui-selected");
		
		var result = $( "#select-result" ).empty(); 
	}

		$(document).ready(function(){
		
		$('#multicheckchecker').change(function(event){
			event.preventDefault();
			$(this).toggleClass('checkedon');
			if( $(this).hasClass('checkedon') )
			{
		  		ajaxPop('/digital-asset-manager/assets/north_buttons/<?php echo $folderid; ?>/multi/', 'layoutnorth',[]);
		  		$('#multiallselector').show(137);
				$( "#selectopt" ).selectable("enable");
			}
			else
			{
		  		ajaxPop('/digital-asset-manager/assets/north_buttons/<?php echo $folderid; ?>/folder/', 'layoutnorth',[]);
		  		$('#multiallselector').hide(137);
	  			$('.files').removeClass('ui-selected');
				$( "#selectopt" ).selectable("disable");
			}
		});
		
		$('#multiallselector').click(function(event){
			event.preventDefault();
		    if( $('#multiallselector span').text() == "select all")
		    {
		    	SelectSelectableElement($("#selectopt"), $("#selectopt li"));
		    	$('#multiallselector span').text('deselect all');
		    }
		    else
		    {
		    	DeSelectSelectableElement($("#selectopt"), $("#selectopt li"));
		    	$('#multiallselector span').text('select all');
		    }
		});
		
			$('#listviewbutton').click(function(event) {
				event.preventDefault();
				viewtype = "list";
			  	ajaxPop('/digital-asset-manager/assets/asset-list/list/<?php echo $folderid; ?>/', 'filesgohere', []);  
			});
			$('#smiconviewbutton').click(function(event) {
				event.preventDefault();
				viewtype = "sm";
			  	ajaxPop('/digital-asset-manager/assets/asset-list/sm/<?php echo $folderid; ?>/', 'filesgohere', []); 
			});
			$('#iconviewbutton').click(function(event) {
				event.preventDefault();
				viewtype = "icon";
			  	ajaxPop('/digital-asset-manager/assets/asset-list/icon/<?php echo $folderid; ?>/', 'filesgohere', []); 
			});
			$('#searchpanebutton').click(function(event) {
				event.preventDefault();
				$('body').layout().toggle('east');
			});
		 
	 $(".pagesortfield a").click( function (event) {
		event.preventDefault();
		ajaxPop($(this).attr('href'), 'filesgohere', []);  
	});
});
</script> 


	<?= $this->fetch('scriptBottom') ?>
</div>
<div class='clear'></div>
