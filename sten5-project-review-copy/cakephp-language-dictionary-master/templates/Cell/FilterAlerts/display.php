<?php
	echo $this->Card->create(['collapsible'=>true]);
	echo $this->Card->header('search filters', []); 
	echo $this->Card->body(); 
	echo "<div id='search-filter-param-list'>";
		foreach($filterParams as $thiskey=>$thisval)
		{
			if(!is_array($thisval))
			{
				echo $this->Html->alert($thiskey.'='.$thisval, [ 'type'=>'info', 'id'=>$thiskey.'-filters', 'class'=>'searchfilteralerts', 'data-filter-key'=>$thiskey ]);
			}
			elseif(count($thisval)>0 && $thiskey !== '_Token' )
			{
				echo $this->Card->create();
				echo $this->Card->header($thiskey, []); 
				echo $this->Card->body(['class'=>'searchfilteralerts p-1 m-0']); 
				
				foreach($thisval as $k=>$v)
				{
					// if($v!='_Token')
					// {
						if(is_array($v))
						{
							foreach($v as $k1=>$v1)
							{
								echo $this->Html->alert( $v1, [ 'type'=>'info', 'id'=>$k1.'-filters', 'class'=>'searchfilteralerts p-1 m-0', 'data-filter-key'=>$thiskey.'['.$k.'][]', 'data-filter-id'=>$v1 ]);
							}  
						}
						else
						{
							echo $this->Html->alert( $v, [ 'type'=>'info', 'id'=>$k.'-filters', 'class'=>'searchfilteralerts p-1 m-0', 'data-filter-key'=>$thiskey, 'data-filter-id'=>$v ]);
						}
					// }
				}
				
				echo $this->Card->end();
			}
		}
	echo "</div>";
	echo $this->Card->end();
