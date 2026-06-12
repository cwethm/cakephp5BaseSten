<div style='width: 100%;'>
	<div style='width: 223px; float: left;' id='actions'>
        
		<span class="btn btn-success fileinput-button dz-clickable">
			<i class="glyphicon glyphicon-plus"></i>
			<span>Add files...</span>
		</span>
		<button type="submit" class="btn btn-primary start">
			<i class="glyphicon glyphicon-upload"></i>
			<span>Start upload</span>
		</button>
		<button type="reset" class="btn btn-warning cancel">
			<i class="glyphicon glyphicon-ban-circle"></i>
			<span>Cancel upload</span>
		</button>
		
		<div id='total-progress' class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
			 <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
		</div>
		
	</div>
	<div style='margin-left: 225px;'>
		<div id="uploadtabs">
			<div id="tabs-added">
			 	<div id="mydropzone" class="dropzone" ></div>
			</div>
			<div id="tabs-completed">
				<div id='donefiles' class="dropzone"></div>
			</div>
			<ul>
			 <li><a href="#tabs-added">upload queue(<span id="filesadded"></span>)</a></li>
			 <li><a href="#tabs-completed">complete(<span id="filesdone"></span>)</a></li>
			</ul>
		</div>
	</div>
</div>
<script>
Dropzone.autoDiscover = false;
var added = 0;
var done = 0; 
	$(document).ready(function() {
		var myDropzone = new Dropzone("div#mydropzone", {
			url: '/digital-asset-manager/assets/upload_director/<?php echo $asset['id']; ?>',
			autoQueue: false, // Make sure the files aren't queued until manually added
			clickable: ".fileinput-button", // Define the element that should be used as click trigger to select files.					
			acceptedFiles: 'image/jpeg,.jpg,.png,.gif,.svg,.bmp,.tiff,.xcf,.ai,.eps,.ps,.RWZ,.RW2,.CR2,.NRW,.EIP,.RAF,.ERF,.NEF,.ARW,.K25,.DNG,.SRF,.DCR,.RAW,.CRW,.BAY,.3FR,.CS1,.MEF,.ORF,.ARI,.SR2,.KDC,.MOS,.MFW,.FFF,.CR3,.SRW,.RWL,.J6I,.X3F,.KC2,.MRW,.IIQ,.PEF,.CXI,.MDC,video/*,audio/*,.doc,.docx,.odt,.pdf,.xls,.xlsx,.ods,.csv,.txt',
		});
		
myDropzone.on("addedfile", function(file) {
  // Hookup the start button
  $("#uploadtabs ul li a span#filesadded").empty();
  added = added + 1;
  $("#uploadtabs ul li a span#filesadded").html(added);
});
		myDropzone.on("complete", function(file) {
			$("#source").prependTo("#destination");
  			$("#uploadtabs ul li a span#filesadded").empty();
		  $("#uploadtabs ul li a span#filesdone").empty();
		  added = added - 1;
		  done = done + 1;
		  $("#uploadtabs ul li a span#filesadded").html(added);
		  $("#uploadtabs ul li a span#filesdone").html(done);
		});

		myDropzone.on("processing", function(file) {
	      this.options.url = "/digital-asset-manager/assets/upload_director/"+thisfolderid+"/";
		});

		// Update the total progress bar
		myDropzone.on("totaluploadprogress", function(progress) {
		  document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
		});

		myDropzone.on("sending", function(file) {
		  // Show the total progress bar when upload starts
		  document.querySelector("#total-progress").style.opacity = "1";
		});

		// Hide the total progress bar when nothing's uploading anymore
		myDropzone.on("queuecomplete", function(progress) {
		  document.querySelector("#total-progress").style.opacity = "0";
		  $(".uploadicon").fadeOut("slow");
		  ajaxPop('/digital-asset-manager/assets/asset_list/'+viewtype+'/'+thisfolderid, 'filesgohere', []);
		});

		// Setup the buttons for all transfers
		// The "add files" button doesn't need to be setup because the config
		// `clickable` has already been specified.
		document.querySelector("#actions .start").onclick = function() {
			if( myDropzone.getFilesWithStatus(Dropzone.ADDED).length > 0)
			{
				$(".uploadicon").fadeIn("slow");
				  myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
			}
		};
		document.querySelector("#actions .cancel").onclick = function() {
		   myDropzone.removeAllFiles(true);
  			$("#uploadtabs ul li a span#filesadded").empty();
		  $("#uploadtabs ul li a span#filesdone").empty();
		  added = 0;
		  done = 0;
		  $("#uploadtabs ul li a span#filesadded").html(added);
		  $("#uploadtabs ul li a span#filesdone").html(done);
		   $(".uploadicon").fadeOut("slow");
		};
		myDropzone.on("complete", function(file) {
		    var addtodone = file.previewElement;
		    $("#donefiles").prepend(addtodone);
		  		//myDropzone.removeFile(file);
		});

	});
</script>

	<script>
	$( function() {
		$( "#uploadtabs" ).tabs().addClass( "ui-tabs-vertical ui-helper-clearfix" );
		$( "#uploadtabs li" ).removeClass( "ui-corner-top" ).addClass( "ui-corner-left" );
	} );
</script>
<style>
	.ui-tabs-vertical { width: 100%; }
	.ui-tabs-vertical .ui-tabs-nav { padding: .2em .1em .2em .2em; float: right; width: 20%; min-width: 136px;}
	.ui-tabs-vertical .ui-tabs-nav li { clear: right; width: 100%; border-bottom-width: 1px !important; border-right-width: 0 !important; margin: 0 -1px .2em 0; }
	.ui-tabs-vertical .ui-tabs-nav li a { display:block; }
	.ui-tabs-vertical .ui-tabs-nav li.ui-tabs-active { padding-bottom: 0; padding-right: .1em; border-right-width: 1px; }
	.ui-tabs-vertical .ui-tabs-panel { padding: 0px; float: left; width: 80%;}
	.ui-tabs { padding: 0px;}
	.ui-widget.ui-widget-content uploadtabs { padding: 0px; border: 0px; background: transparent;}
	.dz-message { color: #919191;}
	#total-progress { opacity: 0; margin: 3px;}
</style>
