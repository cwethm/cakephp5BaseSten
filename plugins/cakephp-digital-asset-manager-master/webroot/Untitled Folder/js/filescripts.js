
	

		 var crumbindex = 0;
$( document ).ready(function() {


	var filemanager = $('.filemanager'),
		breadcrumbs = $('.breadcrumbs'),
		fileList = filemanager.find('.data');

	// Start by fetching the file data from scan.php with an AJAX request
	refreshFolder('1', null);
		
		// This function helps you find your way back to the shack
		function moveCrumbs(name, id) {
				$(".crumblink").each(function(index, element){
						 if($(this).data("assetid") == id)
						 {
						 	 $(".crumblink:gt("+index+")").remove();
						 	 $(this).remove();
						 	 crumbindex = index;
						 	 return false;
						 }
					 });
				var url = $('.breadcrumbs').html();

				url += '<a class="crumblink" data-assetid="'+id+'" data-index="'+crumbindex+'"><span class="folderName">' + name + '</span> <span class="arrow">→</span></a> ';
				crumbindex++;
				breadcrumbs.text('').append(url);
			}
		
   $( "#closebrowserbutton" ).button().on( "click", function() {
   	 javascript:window.close();
   });
		
  	$( "#homebrowserbutton" ).button().on("click",  function( event ) {
				event.preventDefault();
				breadcrumbs.empty();
				crumbindex = 0;
				refreshFolder($(this).data("assetid"), null);
		 } );	
				
		// This function escapes special html characters in names

		function escapeHTML(text) {
			return text.replace(/\&/g,'&amp;').replace(/\</g,'&lt;').replace(/\>/g,'&gt;');
		}
		// This gets foldercontents and fills the browser area

		function refreshFolder(id, crumno = null) {
				$.get('\/dam-plugin\/dams\/getdam\/'+id, function(data) {
					fileList.empty();
		
				response = [data],
					currentPath = '',
					breadcrumbsUrls = [];

				var folders = [],
					files = [];
			
					var yaho = JSON.parse(response[0]);
					moveCrumbs(escapeHTML(yaho.results[0].name), id);
					
				yaho.results.forEach(function(d){
					var assetclass = d.dam_asset_type.category;
						var details = "";
						var icon = "";
					if(assetclass == "folder")
					{
						var itemsLength = d.child_dams.length,
						name = escapeHTML(d.name),
						icon = '<span class="icon folder"></span>';

						if(itemsLength) {
							icon = '<span class="icon folder full"></span>';
						}

						if(itemsLength == 1) {
							details += ' item';
						}
						else if(itemsLength > 1) {
							details += ' items';
						}
						else {
							details = 'Empty';
						}

					}
					if(assetclass == "file")
					{
						details = d.description.substring(0,13);
						if(typeof d.dam_files[0] === 'undefined') {
							 // does not exist
							icon = '<span class="icon file f-generic">'+d.dam_asset_type.name+'</span>';
						}
						else {
							 // does exist
							ext = d.dam_files[0].file.substr(d.dam_files[0].file.lastIndexOf('.') + 1);
							icon = '<span class="icon file f-'+ext+'">'+ext+'</span>';
						}


					}
					var file = $('<li class="'+assetclass+'s"><a href="#" data-assetid="'+d.id+'" title="'+d.name+'" class="'+d.dam_asset_type.category+'">'+icon+'<span class="name">'+d.name+'</span> <span class="details">'+details+'</span></a></li>');
						file.appendTo(fileList);
							});
					$( ".folder" ).click( function( event ) {
						event.preventDefault();
						refreshFolder($(this).data("assetid"), breadcrumbs.html());
				 } );
				 
				 	$( ".crumblink" ).click( function( event ) {
						event.preventDefault();
						refreshFolder($(this).data("assetid"), 1);
				 } );
				 
				 
		$(".file").click(function(e){
						e.preventDefault();
			 var getid = $( this ).data("assetid");
			 $.ajax({url: "\/dam-plugin\/dams\/nabone\/"+getid+"\/", success: function(result){
			 	  var thisquote = jQuery.parseJSON(result);
				  $('#dialogBox div.ui-layout-north').html("<h1>" + thisquote.dam.name + "</h1>");
				  dialogLayout.initContent('north');
				  $('#dialogBox div.ui-layout-east').html(thisquote.dam.created + "<br>" +thisquote.dam.modified );
				  dialogLayout.initContent('east');
				  var previewpanel = "";
				 
				  if(typeof thisquote.dam.dam_files[0] === 'undefined')
				  {
				  		previewpanel += thisquote.dam.description;
				  }
				  else 
				  {
  			  		  var dirurl = thisquote.dam.dam_files[0].dir.replace(/webroot\//i,"") ;
  			  		  var fileurl = thisquote.dam.dam_files[0].file;
  			  		  
					  if(thisquote.dam.dam_files[0].mimetype == "image/jpeg" ||thisquote.dam.dam_files[0].mimetype == "image/png" ||thisquote.dam.dam_files[0].mimetype == "image/gif" )
					  {
					  		var imgurl = "/img/default.png";
					  		if(UrlExists("/"+dirurl+"preview-300x300-"+fileurl))
					  		{
					  			imgurl = "/"+dirurl+"preview-300x300-"+fileurl;
					  		}
					  		else
					  		{
					  			imgurl = $.ajax({
									 type: 'POST',       
									 url: "\/dam-plugin\/dam-files\/checkpreview\/"+thisquote.dam.dam_files[0].id+"\/",
									 dataType: 'html',
									 async:false,
									 success: function(data) {
										  return data;
									 }
								}).responseText;
						  	}
					  		previewpanel += "<img src='"+imgurl+"'>" + "<br>" + thisquote.dam.description;
					  }
				  }
				  $('#dialogBox div.ui-layout-center').html(previewpanel);
				  dialogLayout.initContent('center');
			 }});
			$('#dialogBox').dialog('open'); 
			return false; 
		});
				 	
			});
			
			
		}
		
});


		
