<?php
/***************************************************
/* pagination element 
/* for collection/object/absctractions entry pagination
/^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^ /**/
?>
	<div class="row paginator pagination m-0  bg-light text-dark border">
        	<div class="col-1 col-grow-1">
		    <p class="mx-auto my-1 align-middle text-center">
		    </p>
		    </div>
        	<div class="col-6">
			<ul class="pagination justify-content-center m-0">
		        <?= $this->Paginator->first('<< ' . __('first')) ?>
		        <?= $this->Paginator->prev('< ' . __('previous')) ?>
		        <?= $this->Paginator->numbers() ?>
		        <?= $this->Paginator->next(__('next') . ' >') ?>
		        <?= $this->Paginator->last(__('last') . ' >>') ?>
		    </ul>
		    </div>
		    <div class="col-2 col-grow-1 text-center">
		  	 <p class="mx-auto my-1 align-middle text-center">
        		<?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
		    </div>
		    <div class="col-2 col-grow-1 text-center">
		  	 <p class="mx-auto my-1 align-middle text-center">
		  	 <?php
                // Define which limit options you want.
                echo $this->Paginator->limitControl([10 => 10, 20 => 20, 50 => 50, 100 => 100, 200 => 200], 20, ['limitForm'=>['class'=>''], 'limitPageParam'=>['id'=>'top_pagination_limiter'], 'limitControl'=>['label'=>'choose limit', 'placeholder'=>'change page limit', 'class'=>'limitcontrol m-0 p-0', 'id'=>'pagelimiter', 'onchange'=>'$("#qsearch-form-limit").val(this.value);$("#qsearchform").submit();']]);
            ?>
            </p>
		    </div>
    </div>
