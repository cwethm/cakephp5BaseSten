<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lexicalEntry
 */
	$newnavlink = "";
	$this->Html->templates([
    'icon' => '<i class="fa fa-{{type}}"></i>'
]);
		$refererpage = explode('?', $refererpage);
		$refererpage = $refererpage[0];
	$addToUrl = '';
	$urlParams = [];
	$passedData = [];
	$pageData = '';
	if(!empty($filterParams) ) {
		if(!EMPTY($filterParams))
		{
			$passedData = $filterParams;
		} 		 
		$concat = ''; 
		$urlParams['pageParams'] = 1;
		$concat = '&';
		foreach($passedData as $k=>$v) {
			if( strtolower($k) != 'direction%5D' && strtolower($k) != 'direction%5D' && strtolower($k) != 'sort%5D' && strtolower($k) != '_method') {
				if(is_array($v)) {
					/** /
					foreach($v as $k1=>$v1) {
						$urlParams[$k.'.'.$k1] = $v1;
						$addToUrl .= $concat.$k.'['.$k1.']='.$v1; 
						$concat = '&';
					}
					/**/
				} else {
					if(!EMPTY($v))
					{
						$urlParams[$k] = $v;
						$addToUrl .= $concat.$k.'='.$v; 
						$concat = '&';
					}
				}
			}
		}
		if(!EMPTY($passedData['actionname']))
		{
			$pageData .= 'actionname='.$passedData['actionname'].$concat;	
		}
		if(!EMPTY($passedData['page']))
		{
			$pageData .= 'page='.$passedData['page'].$concat;	
		}
		if(!EMPTY($passedData['sort']))
		{
			$pageData .= 'sort='.$passedData['sort'].$concat;	
		}
		if(!EMPTY($passedData['direction']))
		{
			$pageData .= 'direction='.$passedData['direction'].$concat;	
		}
		$pDfirstConcatChar = substr($pageData, 0, 1);  // returns first character for get Data to make sure it's a ?
		/**/
		if($pDfirstConcatChar!='?' && strlen($pageData) > 0 )
		{
			if($pDfirstConcatChar=='&')
			{
				$pageData = '?'.trim('$pageData', '&?');
			}
			else
			{
				$pageData = '?'.$pageData;
			}
		}
			$firstConcatChar = substr($addToUrl, 0, 1);  // returns first character for get Data to make sure it's a ?
		/**/
		if($firstConcatChar!='?' && strlen($addToUrl) > 0 )
		{
			if($firstConcatChar=='&')
			{
				$addToUrl = '?'.trim('$addToUrl', '&?');
			}
			else
			{
				$addToUrl = '?'.$addToUrl;
			}
		}
		/**/
	}
?>
<!-- Nav tabs -->
<?php
	$newnavlink =  "";
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-sm-12 col-lg-2 col-xl-1 dark">
			<nav class="navbar navbar-dark">
			<?php
				echo $this->element('side_bar/nav_links', ['pageData'=>$pageData]);
			?>
			</nav>
		</div>
		<div class="col-md-9 col-sm-12 col-lg-10 col-xl-11">
			<div class="tab-content container">
				<div class="tab-pane container active col-sm-12" id='edit-details-pane' role='tabpanel'>  
				    <div class="row">
				        <div class="col-6">
				            <?php //
								echo $this->element('LanguageDictionary.words/edit-core'); 
							?> 
				            <?php //
								echo $this->element('LanguageDictionary.words/edit-forms'); 
							?> 
				        </div>
				        <div class="col-6">
				            <?php //
								echo $this->element('LanguageDictionary.words/edit_core_sense'); 

								if($this->UserAuth->HP( 'Forms', 'edit-query-string-forms', 'LanguageDictionary')) 
								{
										echo $this->element('LanguageDictionary.words/edit-query-string-forms'); 
								}
							?> 
				        </div>
				    </div>
			    </div>
			    <?php
					$newnavlink .=  "<li>".$this->Html->link("Lexicon Entry", '#edit-details-pane', ['class'=>'nav-link nav-link-light active', 'style' => 'color: black;','data-toggle'=>'tab'])."</li>";
				?>					
				<?php
				/*** media-usage-tab
				*************************** 
				/*************************/
				?>
				<div class='tab-pane container fade col-sm-12' id='sense-media-pane' role='tabpanel'>
					<div class="row"> 
					  <div class="col-sm-12 col-md-6 p-0">
							<?php //
								echo $this->element('words/media-list'); 
								/** /
								/**/
							?>
					  </div>
					  <div class="col-sm-12 col-md-6 p-0">
							<?php //
								echo $this->element('words/edit-cover-media'); 
								echo $this->element('words/usages-list'); 
								/** /
								/**/
							?>
					  </div>
					</div>
				</div>
				<?php
					$newnavlink .= "<li>".$this->Html->link("Usage/Media", '#sense-media-pane', ['class'=>'nav-link nav-link-dark', 'data-toggle'=>'tab'])."</li>"; 
				?> 

				<?php
				/*** media-usage-tab
				*************************** 
				/*************************/
				?>
				<div class='tab-pane container fade col-sm-12' id='version-history-pane' role='tabpanel'>
					<div class="row"> 
					  <div class="col-sm-12 col-md-6 p-0">
							<?php //
								echo var_dump($versions); 
								/** /
								/**/
							?>
					  </div>
					  <div class="col-sm-12 col-md-6 p-0">
							<?php //
								echo "HW!";
								/** /
								/**/
							?>
					  </div>
					</div>
				</div>
				<?php
					$newnavlink .= "<li>".$this->Html->link("VersionHistory", '#version-history-pane', ['class'=>'nav-link', 'style' => 'color: black;','data-toggle'=>'tab'])."</li>"; 
				?> 
			</div>
			<?php
				/*** comments-tab
				*************************** 
				/*************************/
			?>
			<div class='tab-pane container fade col-sm-12' id='comments-pane' role='tabpanel'>
				<div class="row"> 
					<div class="col-sm-12 p-0">
						<?php //
							echo $this->element('Comments/comments'); 
							$item = $lexicalEntry;
							echo $this->Comment->form($item); 
							/**/
						?>
					</div>
				</div>
			</div>
			<?php
				$newnavlink .= "<li>".$this->Html->link("Comments", '#comments-pane', ['class'=>'nav-link', 'style' => 'color: black;','data-toggle'=>'tab'])."</li>"; 
			?>
		</div>	
	</div>	
</div>	
<script>
	$(document).ready(function(e) {
		 $("#entrytags").tagit({
			 allowSpaces: true,
			 placeholderText: 'add tag',
			afterTagAdded: function(event, ui) {
					/* save Function or form submit */
					// $("#wordeditformid").submit();
					/**/
				if(ui.duringInitialization !== true)
				{
					saveTags("#entrytags");
				}
			},
			afterTagRemoved : function(event, ui) {
					/* save Function or form submit */
					// $("#wordeditformid").submit();
					/**/
				saveTags("#entrytags");
			}
		});
		
// add event listener to populate a form
var exampleModal = document.getElementById('myFormsModal')
exampleModal.addEventListener('show.bs.modal', function (event) {
  // Button that triggered the modal
  var thisbutton = event.relatedTarget;
  // tr of data-table  
  // Extract info from data-bs-* attributes
  //var recipient = thisbutton.getAttribute('data-bs-field-stuff');
  var recipient = $(thisbutton).data('bs-field-word');
  
    var dataArr = [];
   // $(thisbutton).closest('tr').find('td').each(function(e){
   //   dataArr.push( this.getAttribute('data-bs-field-name')+":"+this.getAttribute('data-bs-field-value') );
   //   $(".form-control[name="+this.getAttribute('data-bs-field-name')+"]").val(this.getAttribute('data-bs-field-value'));
   //  console.log(this.getAttribute('data-bs-field-name'));
   //  });
  // If necessary, you could initiate an AJAX request here
  // and then do the updating in a callback.
  //
  // Update the modal's content.
  var modalTitle = exampleModal.querySelector('.modal-title')
 // var modalBodyInput = exampleModal.querySelector('.modal-body input')

  modalTitle.textContent = 'New Linguistic Form for ' + recipient
 // modalBodyInput.value = recipient
})
		$('.form-save').click(function(e) {
			e.preventDefault();
			var form = $(this).closest("form");
			var formData = form.serialize();
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action'),
				datatype: 'json',
				data: formData,
				beforeSend: function(xhr) {
					xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded'); 
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				},
				complete: function()
				{
				$("#loading").hide(200);  
				   $('.wordsaveddiv').hide(8900);
				}
			});				
		});
		// cover media update/save
		// ajax submit main form
		$("#choosecoverimg").change(function(e){
			e.preventDefault();
			var form = $('#editcovermediacard');
			var formData = form.serialize();
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action'),
				datatype: 'json',
				data: formData,
				beforeSend: function(xhr) {
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				},
				complete: function()
				{
					$("#loading").hide(200);  
				   $('.wordsaveddiv').hide(8900);
				}
			});
		});
		$("#choosecoversound").change(function(e){
			e.preventDefault();
			var form = $('#editcovermediacard');
			var formData = form.serialize();
			// send form with ajax
			$.ajax({
				type: "POST",
				url: form.attr('action'),
				datatype: 'json',
				data: formData,
				beforeSend: function(xhr) {
					$("#loading").show(200);  
				},
				error: function( xhr )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:red;">x'+xhr.msg+'</div>');
				},
				success: function( data )
				{
				   $('.wordsaveddiv').show();
					$('.wordsaveddiv').html('<div style="color:green;">saved</div>');
				},
				complete: function()
				{
					$("#loading").hide(200);  
				   $('.wordsaveddiv').hide(8900);
				}
			});
		});
		// cover media update/save
	});
</script>
<script>
	function updateAllCKEForms()
	{
		for (instance in CKEDITOR.instances) {
				CKEDITOR.instances[instance].updateElement();
		}
	}
	function emptyAllCKEForms()
	{
		for (instance in CKEDITOR.instances) {
				CKEDITOR.instances[instance].setData('');
		}
	}
	$(document).ready(function() { 
			$("a.reply").click( function(e){
					e.preventDefault();
					var rid=this.dataset.id; 
					$("div.replyform").find("[data-rid='"+rid+"']").attr('display', 'block');
				}); 
	});
</script>
<div style="display:none;">
<?php echo $this->Search->addForm('LinguisticDescriptions', ['legend'=>false]);?>
<!-- <?php // echo $this->Search->addForm('Attachments', ['legend'=>false]);?> -->
</div>

<?php
	//echo $this->element('Feedback.sidebar');  
	echo $this->fetch('scriptBottom'); 
?>