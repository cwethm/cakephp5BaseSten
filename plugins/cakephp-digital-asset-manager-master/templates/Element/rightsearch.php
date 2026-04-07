<div id='SearchBox'>

	<div id="SearchBoxPanel">


	<div class="SearchSpace" id="searchspace">


		<label for="ssearchbox">Search using descriptions, keywords and resource numbers</label>
	
		<form id="right_search_form" method="post" action="http://henrycwetha.trial.resourcespace.com/pages/search.php" onsubmit="return CentralSpacePost(this,true);">
				<div class="ui-widget">
		     <input id="ssearchbox" name="search" type="text" class="SearchWidth ui-autocomplete-input" value="" autocomplete="off"><span role="status" aria-live="polite" class="ui-helper-hidden-accessible"></span>
		     </div>
	



		<input type="hidden" name="resetrestypes" value="yes">
		<div id="searchbarrt">
		
		<div class="tick"><input type="checkbox" id="rttickallres" name="rttickallres" onclick="jQuery(&quot;#simple_search_form .tickbox&quot;).each (function(index,Element) {jQuery(Element).attr(&quot;checked&quot;,(jQuery(&quot;#rttickallres&quot;).attr(&quot;checked&quot;)==&quot;checked&quot;));}); HideInapplicableSimpleSearchFields(true); " checked="checked">&nbsp;All resources</div>
					<div class="tick tickindent"><input class="tickbox" id="TickBox8" type="checkbox" name="resource8" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox8">&nbsp;Artifacts</label></div>		<div class="tick tickindent"><input class="tickbox" id="TickBox9" type="checkbox" name="resource9" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox9">&nbsp;Maps</label></div>		<div class="tick tickindent"><input class="tickbox" id="TickBox10" type="checkbox" name="resource10" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox10">&nbsp;sounds</label></div>		<div class="tick tickindent"><input class="tickbox" id="TickBox7" type="checkbox" name="resource7" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox7">&nbsp;Photographs</label></div>		<div class="tick tickindent"><input class="tickbox" id="TickBox1" type="checkbox" name="resource1" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox1">&nbsp;Paintings</label></div>		<div class="tick tickindent"><input class="tickbox" id="TickBox2" type="checkbox" name="resource2" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox2">&nbsp;Manuscripts</label></div>		<div class="tick tickindent"><input class="tickbox" id="TickBox5" type="checkbox" name="resource5" value="yes" checked="checked" onclick="HideInapplicableSimpleSearchFields(true);resetTickAll();"><label for="TickBox5">&nbsp;Drawings</label></div><div class="spacer"></div>
						     
		             </div>
		             <div class="SearchItem" id="simplesearch_81" title="">Heritage<br>
		     
		     <select class="SearchWidth" name="field_drop_heritage" id="field_81" onchange="FilterBasicSearchOptions('heritage',0);"><option value=""></option>                        <option value="Dutch">Dutch</option>
		                                             <option value="French">French</option>
		                                             <option value="Greek">Greek</option>
		                                             <option value="Iranian">Iranian</option>
		                                             <option value="Italian">Italian</option>
		                     </select>    <div class="clearerleft"> </div>
		 </div>
		         <div class="SearchItem" id="simplesearch_1" title="">Keywords - Subject<br>
		     
		     <select class="SearchWidth" name="field_drop_keywords" id="field_1" onchange="FilterBasicSearchOptions('keywords',0);"><option value=""></option>                        <option value="Animal">Animal</option>
		                                             <option value="Architecture">Architecture</option>
		                                             <option value="Children">Children</option>
		                                             <option value="Hunting">Hunting</option>
		                                             <option value="Military">Military</option>
		                                             <option value="Nature">Nature</option>
		                                             <option value="Portrait">Portrait</option>
		                                             <option value="War">War</option>
		                     </select>    <div class="clearerleft"> </div>
		 </div>
		 	
		
		<div id="basicdate" class="SearchItem" title="">	
	
					 By date<br>
		<select id="basicyear" name="year" class="SearchWidthHalf">
			       <option selected="selected" value="">Any year</option>
			       <option>2016</option><option>2015</option><option>2014</option><option>2013</option><option>2012</option><option>2011</option><option>2010</option><option>2009</option><option>2008</option><option>2007</option><option>2006</option><option>2005</option><option>2004</option><option>2003</option><option>2002</option><option>2001</option><option>2000</option><option>1999</option><option>1998</option><option>1997</option><option>1996</option><option>1995</option><option>1994</option><option>1993</option><option>1992</option><option>1991</option><option>1990</option><option>1989</option><option>1988</option><option>1987</option><option>1986</option><option>1985</option><option>1984</option><option>1983</option><option>1982</option><option>1981</option><option>1980</option>	        </select> 
	
			     	
			     <select id="basicmonth" name="month" class="SearchWidthHalf SearchWidthRight">
			       <option selected="selected" value="">Any month</option>
			       <option value="01">January</option><option value="02">February</option><option value="03">March</option><option value="04">April</option><option value="05">May</option><option value="06">June</option><option value="07">July</option><option value="08">August</option><option value="09">September</option><option value="10">October</option><option value="11">November</option><option value="12">December</option>	
			     </select> 
	
			     	
	
			         

	
	
		 

		</div>

	
	
		<!--				
		<div class="SearchItem">By Category<br />
		<select name="Country" class="SearchWidth">
		  <option selected="selected">All</option>
		  <option>Places</option>
			<option>People</option>
		  <option>Places</option>
			<option>People</option>
		  <option>Places</option>
		</select>
		</div>
		-->
	
		
	
	
	
	
			
		<div class="SearchItem" id="simplesearchbuttons" title=""><input name="Clear" id="clearbutton" class="searchbutton" type="button" value="&nbsp;&nbsp;Clear&nbsp;&nbsp;" onclick="document.getElementById('ssearchbox').value=''; document.getElementById('basicyear').value='';document.getElementById('basicmonth').value='';ResetTicks();"><input name="Submit" id="searchbutton" class="searchbutton" type="submit" value="&nbsp;&nbsp;Search&nbsp;&nbsp;"></div>			
	  </form>
	  <br>
		 <p><i aria-hidden="true" class="fa fa-fw fa-globe"></i>&nbsp;<a onclick="return CentralSpaceLoad(this,true);" href="http://henrycwetha.trial.resourcespace.com/pages/geo_search.php">Geographic search</a></p>  <p><i aria-hidden="true" class="fa fa-fw fa-search-plus"></i>&nbsp;<a onclick="return CentralSpaceLoad(this,true);" href="http://henrycwetha.trial.resourcespace.com/pages/search_advanced.php">Advanced search</a></p>
	  
	  	
		 <!-- END of Searchbarreplace hook -->
		</div>
	</div>
</div>
