<?php
	echo $this->Card->create(['collapsible'=>true]);
	echo $this->Card->header('search filters', []); 
	echo $this->Card->body(); 
	echo "<div id='search-filter-param-list'>";

	echo "</div>";
	echo $this->Card->end();
