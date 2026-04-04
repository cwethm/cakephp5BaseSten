<?php
/*
	this is the list of Stories
*/
?>
<div class="card bg-info  shadow p-1 mb-0 ">
    <!-- // <form method="post" accept-charset="utf-8" role="form" action="/language-dictionary/lexical-entries/edit/1"> // -->    
<?php
    echo $this->Form->create($lexicalEntry);
?>
        <div class="card-header shadow p-1 mb-0 ">
            <h5 class="col-12">
                <button type="button" class="form-save float-right btn btn-primary">
                    save 
                    <span class="wordsaveddiv"></span>
                </button> core entry data
            </h5>
        </div>
        <div class="card-body bg-light">
           <div class="row"> 
                <div class="form-floating mb-3 mt-3 col-9">
                  <input type="text" class="form-control" id="lexical-entries-name" placeholder="Cardinal Word" name="name" autocomplete="canonical-form" value="<?= $lexicalEntry->name ?>">
                </div>
                <div class="col-3 p-3">Canonical Form
                </div>
            </div>
        
           <div class="row"> 
                <div class="form-floating mb-3 mt-3 col-9">
                  <input type="text" class="form-control" id="lexical-entries-translated" placeholder="Translated Word" name="translated" value="<?= $lexicalEntry->translated ?>">
                </div>
                <div class="col-3 p-3">Translated Form
                </div>
            </div>
           <div class="row"> 
                <div class="col-3 p-3">
                    <?php
						echo $this->Form->input('entry_type', [
							'readonly'=>'readonly',
							'prepend' => 'entry type',
							'label' => false,
							'options' => ['word'=>'word','phrase'=>'phrase','part'=>'part']
						]);
					?>
                </div>
                <div class="col-9 p-0"><label for="entry-type">Entry Type</label>
                </div>
            </div>
            
           <div class="row"> 
                <div class="col-3 p-3">
                    <?php
					    echo $this->Form->input('part_of_speech', [
						    'readonly'=>'readonly',
						    'prepend' => 'part of speech',
						    'label' => false,
						    'options' => $valueSetArray['part_of_speech']
					    ]);
				    ?>
                </div>
                <div class="col-9 p-0"><label for="part-of-speech">Part of Speech</label>
                </div>
            </div>
            <?php //
                echo $this->element('LanguageDictionary.words/dictionary-lex-assoc-form'); 
            ?> 
            <div class="row">
                <!-- // tagit widget-->
                <div class="col-3">
                    <label for="entrytags" class="control-label">
                        Tags
                    </label>
                </div>
                <div class="col-9">
                      <?php
						echo $this->Form->input('tags', ['type'=>'text', 'id'=>'entrytags']);
					  ?>
                </div>
            </div> 
                <div class="row card bg-secondary border border-warning">
                    <div class="card-header bg-dark text-light col-12">linguistic properties of Canonical Form</div>
                        <div class="row card-body p-2"> 
                            <!-- // button to add linguistic properties -->
                            <!-- // list of linguistic properties -->
                            <?php //
                                echo $this->element('words/linguistic-details-table'); 
                            ?>
                        </div> 
                    </div>
                </div>
            </div>
        
        <div class="card-footer">
            <div class="row m-0 p-0 text-end">
                <div class="col-6">
                    <span class="wordsaveddiv"></span>
                </div>
                <div class="col-6 text-end">
                    <?php
                        echo $this->Form->submit('save', ['class'=>'form-save m-0']); 
                    ?>
                </div>
            </div>
       </div>

    <?php
        echo $this->Form->end(); 
    ?>
</div>
