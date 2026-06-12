<?php
/*
	this is the list of Stories
*/
?>
<div class="accordion p-3 row" id="dictionariesaccordion">
    <div class="card col-12">
        <div class="row card-header accordion-header">
            <div class="col-12">
              <span class="mb-0">
              <a class="card-link collapsed accordion-button btn m-0 p-0" data-bs-toggle="collapse" href="#collapseDictionariesIds" style="margin:5px auto;" aria-expanded="true">
                Add Entry To Dictionaries
                </a>
              </span>
            </div>
        </div>
        <div class="row card-body p-0">
             <div id="collapseDictionariesIds" class="row hide collapse col-12" data-parent="#dictionariesaccordion" style="">
                    <?php
                        echo $this->Form->control('dictionaries._ids', [
                            'type' => 'select',
                            'options' => $dictionaries,
                            'label' => false,
                            'class' => 'form-check',
                            'multiple' => 'checkbox'
                        ]);
                    ?>
            </div>
        </div>
    </div>
</div>
