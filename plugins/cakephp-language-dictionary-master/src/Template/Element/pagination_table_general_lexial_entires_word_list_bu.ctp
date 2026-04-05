<?php
	// $finderoptions = json_decode($finderoptions);
	// $this->Paginator->config($filterParams);
	$this->Paginator->options([
		'model' => 'LexicalEntriesWordLists'
	]);
 ?>  
	<div class="row paginator pagination m-0  bg-light text-dark border">
        	<div class="col-1 col-grow-1">
		    <p class="mx-auto my-1 align-middle text-center">
		   		 <?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}')]) ?>
		    </p>
		    </div>
        	<div class="col-6">
			<ul class="paginator pagination justify-content-center m-0">
		        <?= $this->Paginator->first('<< ' . __('first')) ?>
		        <?= $this->Paginator->prev('< ' . __('previous')) ?>
		        <?= $this->Paginator->numbers(['url'=>$filterParams]) ?>
		        <?= $this->Paginator->next(__('next') . ' >') ?>
		        <?= $this->Paginator->last(__('last') . ' >>') ?>
		    </ul>
		    </div>
		    <div class="col-2 col-grow-1 text-center">
		  	 <p class="mx-auto my-1 align-middle text-center"> <?= $this->Paginator->counter(['format' => __('{{count}} rows')]) ?></p>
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
<script>
$(document).ready(function() {
		var regex = /^(.+?)(\d+)$/i;
		var cloneIndex = $(".clonedInput").length;
		$('#qsearchform').find(".clonedInput").clone()
			.appendTo("#top_pagination_limiter")
			.attr("id", "clonedInput" +  cloneIndex)
			.find("*")
			.each(function() {
				var id = this.id || "";
				var match = id.match(regex) || [];
				if (match.length == 3) {
				this.id = match[1] + (cloneIndex);
				}
			});		
/**/
	$('#updateWordListsLexicalEntriesIndex .pagination li a').click(function (event) {
		event.preventDefault();
		var thisHref = $(this).attr("href");
		if (!thisHref) {
			return false;
		}
		//  if( 1 )
		if( !$(this).hasClass('alink') &&  !$(this).hasClass('deleteActionLink')  )
		{
			$.ajax({
					type: 'post',
					data: <?php echo json_encode($finderoptions); ?>,
					url: thisHref+'<?php if(!EMPTY($addToUrl)){echo rawurldecode("&".$addToUrl); } ?>',
					beforeSend: function(xhr) {
						xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
						//$('#pagination-container').hide(23);
						$("#loading").show(20); 
					},
					success: function(response) {
						if (response.error) {
							alert(response.error);
							console.log(response.error);
						} 
						if(response.content)
						{
							$('#pagination-container').html(response.content);
						}
						else
						{
							//console.log(response);
							$('#pagination-container').html(response);
						}
					},
					error: function(e) {
						alert("An error occurred: " + e.responseText.message);
						console.log(e);
					},
					complete: function(string){
						document.body.scrollTop = 0;
						document.documentElement.scrollTop = 0;
						//$("#pagination-container").show(200); 
						$("#loading").hide(20); 
					} 
				});
			return false;
		}
		else
		{
			if(!$(this).hasClass('alink') && !$(this).hasClass('deleteActionLink'))
			{
				window.location.href = thisHref;
			}
		}
	});
});
</script>
