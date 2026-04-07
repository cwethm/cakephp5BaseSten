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
	$pagingUrl = $this->Paginator->generateUrlParams($finderoptions, 'LexicalEntries');
	$backToUrl = html_entity_decode($finderoptions['backUrl']);
	unset($finderoptions['backUrl']);
?>
<div class='container-fluid'>
	<div class="row">
	  <div class="col-sm-12 col-md-2"><!-- // side nav menu // -->
		<ul id="side-nav-menu" class="nav nav-tabs flex-column">
			<li><?php
				echo $this->Form->postButton(__('<-- Back to Dictionary'), $backToUrl, [ 'data'=>$finderoptions, 'class' => 'ui-button', 'style' => 'margin-left: 55px;', 'escape'=>true, 'method'=>'post']); 
				?>
			</li>
        <li class="heading"><?= __('Actions') ?></li>
			<li>&nbsp;</li> 
		</ul>
	  </div><!-- // end of side nav menu // -->
	  
		<?php 
		/*** core edit details-pane
		*************************** 
		/*************************/
		?>
		
		<div class="container  col-sm-12 col-md-10">
			<?php 
				echo $this->Card->create();
				echo $this->Card->header( ['class' => 'bg-primary p-2']);
				echo $this->Card->title(
			      '<h2 class="m-2"><span>'.$lexicalEntry->name.'</span>
			      <sup class="ml-5"><span class="badge bg-secondary badge-secondary small">'.$lexicalEntry->part_of_speech.'</span></sup></h2>',
			     ['class="bg-secondary'] );
			?>
	          <div class="row">
			      <div class="card col-sm-12 col-md-9">
				     <h3><?= h($lexicalEntry->translated) ?></h3>
				     <?php
					     echo $this->Card->startGroup();
						if(!EMPTY($lexicalEntry->sense->definition))
						{
						    echo $this->Card->create('Definition', ['title' => ['tag' => 'h2']]);
							echo $lexicalEntry->sense->definition;
						}
						if(!EMPTY($lexicalEntry->sample_sentences) AND count($lexicalEntry->sample_sentences)>0)
						{
						    echo $this->Card->create('sample sentences', ['title' => ['tag' => 'h4']]); // You don't need to close the previous panel!
							echo "<div class='shadow-sm border'><p>";
							echo "<ul>";
							foreach($lexicalEntry->sample_sentences as $sentence)
							{
								echo "<li id='previewpopsentence".$sentence->id."'";
								if(!EMPTY($sentence->sounds[0]) && !EMPTY($sentence->sounds[0]->media_asset->path))
								{  
									echo " class='playaudioitem' onclick='$.playSound(\"/files/".$sentence->sounds[0]->media_asset->path."\")'><button class='btn'><i class='fa fa-play'></i></button";
								}
								echo ">".$sentence->value."<div class='clear'></div></li>";
							}
							echo "</ul></p></div>";
						}
						if(!EMPTY($lexicalEntry->other_forms))
						{
						    echo $this->Card->create('Other Forms', ['title' => ['tag' => 'h1']]);
							echo "<div class='shadow-sm border'><p>";
							echo "<ul>";
							    foreach($lexicalEntry->other_forms as $form)
							    {
								    echo "<li>".$form->form_type." : ".$form->written_representation."</li>";
							    }
							    echo "</ul></p></div>";
						    echo "</div>";  
						}
						echo $this->Card->endGroup();
					?>
			      </div>
			      <div class="card col-sm-12 col-md-3 p-5">
	                <?php //
		                echo $this->element('words/cover-media', ['word'=>$lexicalEntry]); 
	                ?>
		          </div>
	          </div>
		     <?php
		     	echo $this->Card->end();
		     ?>
    	</div>
	</div>
</div>
