<?php
/** /
// 2020 04 07 new editing layout
// examples/media tab
/**/
?>
	<div class="col-sm-6"> 
		<div class="card bg-info p-3">
			<?php			
				 echo $this->element('words/media-form');
				 echo $this->element('words/edit_media_list');
			?>
		</div>
	</div>
	<div class="col-sm-6"> 
		<div class="card bg-info p-3">
			<?php //
				//
				echo $this->element('words/edit-cover-media'); 
				echo $this->element('add_usage'); 
				//
				echo $this->element('words/usages-list'); 
				
			?>
		</div>
	</div> 