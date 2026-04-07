
	  	<?php
  			echo "<div id='tertiary_synonymsviewaccordion'>";
	  		if(!EMPTY($word->tertiary_synonyms))
	  		{
				foreach($word->tertiary_synonyms as $tert)
				{
					echo "<h3 style='font-weight:black;'>tertiary_synonyms";
					echo ":</h3>";
					echo "<div><p>";
					echo $tert->synonym;
					echo "</p></div>";
				}
	  		}
			echo "</div>";