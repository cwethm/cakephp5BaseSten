function setFileField(field, value, furl, thistype, funcNum)
{
	if(funcNum=='none')
	{	
		if(thistype =='image'||thistype =='file')
		{
			//var ext = value.substr(value.lastIndexOf('.') + 1);
			var thisfield = "#"+field;
			var thisthumb = "#"+field+"thumb";
			var thispreviewname = field+"name";
			furl = furl.replace('/img//img/g', "img");
			if( thistype == 'png' || thistype == 'jpg' || thistype == 'gif' || thistype == 'image')
			{
				window.opener.$(thisthumb).attr("src", furl);
			}
			else
			{
				window.opener.$(thisthumb).html("<font color='red'>"+furl+" file is selected</font>");
			}
			window.opener.$(thisfield).val( value );
		}
	}
	else
	{
		window.opener.CKEDITOR.tools.callFunction( funcNum, furl );
	}
	window.close();
}


function ajaxPageChange(id, action)
{
  $.ajax({
    url: "/digital-asset-manager/assets/"+action+"/"+id+"/",
});
  
}

   
function movesort(direction, id)
{
    $.ajax({
       url:"/damplugin/dams/setsortorder/"+id+"/",
       type:'GET',
       success: function(data){
                $("#updateDams").html(data);
       }
    });
    /* /**/
   
	
}


function checkOptionChecks()
{
	var checkthis = false;
	$('.multiAllNone').each(function() {
		var target = $('.multiAllNone',this);
		if(target.prop('selected') == true)
		{
			checkthis = true;
		}
	});
	multiselectactive = checkthis;
}

function ajaxPop(suburl, updatediv, options = array() )
{
    $.ajax({
       url:suburl,
		headers: {
			'X-CSRF-Token': Cookies.get('csrfToken')
		},
		beforeSend: function(xhr) {
			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		},
		success: function(response) {
			if (response) {
				$('#'+updatediv).html(response);
			}
		},
		error: function(e) {
			//alert("An error occurred: " + e.responseText.message);
			console.log(e);
		}
	});
    
}

function fieldsToArr(item, index) {
    qstr += index + "=" + item + "&"; 
}

function save_ajax(fields = array(), saveurl, updatealertdiv) {
	
	var updateelement = document.getElementById(updatealertdiv);  
				
	updateelement.innerHTML="<img src='"+url+"img/loading.gif' />"; 
	
	var qstr = '';
	fields.forEach(fieldsToArr);
	
	var xmlHttpReq = false;
	var self = this;
	// Mozilla/Safari
	if (window.XMLHttpRequest) {
		self.xmlHttpReq = new XMLHttpRequest();
	}
	// IE
	else if (window.ActiveXObject) {
		self.xmlHttpReq = new ActiveXObject("Microsoft.XMLHTTP");
	}
	self.xmlHttpReq.open('POST', saveurl, true);
	self.xmlHttpReq.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	self.xmlHttpReq.onreadystatechange = function() {
		if (self.xmlHttpReq.readyState == 4) {
			if (self.xmlHttpReq.responseText==1) { 
				updateelement.innerHTML="<font color='red'>Failed</font>";
			} else {
				updateelement.innerHTML="<font color='green'>Saved</font>";
			}
		}
	}
	self.xmlHttpReq.send(qstr);
}


	function infoPopit(infoid)
	{
		infourl = '/digital-asset-manager/assets/get-details-pane/'+infoid+'/';
		nameurl = '/digital-asset-manager/assets/ass-name/'+infoid+'/';
		prevurl = '/digital-asset-manager/assets/get-preview-pane/'+infoid+'/';
		ajaxPop(infourl, 'dialogeastdiv', [] );
		ajaxPop(nameurl, 'dialognorthdiv', [] );
		ajaxPop(prevurl, 'dialogcenterdiv', [] );
	/**/
		$('#page-mask').show(42);
		$('#dialogBox').dialog( "open" );
	}
	
	
	 function newFolder( myform, folderloc, viewtype )
	 {
		$.ajax({
			   url : '/digital-asset-manager/assets/flexsave',
			   type : 'POST',
			   data : myform,
			   processData: false,  // tell jQuery not to process the data
			   contentType: false,  // tell jQuery not to set contentType
			   success : function(data) {
				   console.log(data); 
			   }
		}).
		done(function(data) {
				   console.log(data); 
		  	ajaxPop('/digital-asset-manager/assets/west_div/folder/', 'layoutwest', []);  
	  		//ajaxPop('/digital-asset-manager/assets/asset_list/'+viewtype+'/'+folderloc+'/', 'filesgohere',[]);
			folderdialog.dialog("close");
		});
	 }
	 
function update_row(model=[], updateDiv, values=[]) {
	noticediv = document.getElementById(updateDiv).innerHTML="<img src='"+url+"img/loading.gif' />"; 
	qstr = "";
	for (var prop in values) {
	  if (values.hasOwnProperty(prop)) {
	  // or if (Object.prototype.hasOwnProperty.call(obj,prop)) for safety...
		alert("prop: " + prop + " value: " + obj[prop])
		if(qstr!=='')
		{
			qstr += "&";
		}
		qstr += prop+'='+values[prop]
	  }
	} 
	var xmlHttpReq = false;
	var self = this;
	// Mozilla/Safari
	if (window.XMLHttpRequest) {
		self.xmlHttpReq = new XMLHttpRequest();
	}
	// IE
	else if (window.ActiveXObject) {
		self.xmlHttpReq = new ActiveXObject("Microsoft.XMLHTTP");
	}
	sendurl = url+model[0]+'/'+model[1]+'/flexsave';
	self.xmlHttpReq.open('POST', sendurl, true);
	self.xmlHttpReq.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	self.xmlHttpReq.onreadystatechange = function() {
		if (self.xmlHttpReq.readyState == 4) {
			if (self.xmlHttpReq.responseText==1) {
				noticediv.innerHTML="<font color='green'>Saved</font>";
			} else {
				noticediv.innerHTML="<font color='red'>Failed</font>";
			}
		}
	}
	self.xmlHttpReq.send(qstr);
}

function UrlExists(url)
{
    var http = new XMLHttpRequest();
    http.open('HEAD', url, false);
    http.send();
    return http.status!=404;
}


function videoPreview(damfile)
{
	return false;
}


function fetchImgVersion(thispath, suffhash)
{
	fileExtension = thispath.substring(thispath.lastIndexOf('.')); 
	filenopath = thispath.substr(0, thispath.lastIndexOf('.')) || thispath;
	returnstring = "/img/";
	returnstring += filenopath;
	returnstring += "."+suffhash;
	returnstring += fileExtension;
	return returnstring;
}

function bytesToSize(bytes) {
   var sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
   if (bytes == 0) return '0 Byte';
   var i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));
   return Math.round(bytes / Math.pow(1024, i), 2) + ' ' + sizes[i];
}

function gotoFolder(damid = null, viewtype = "icon")
{
	var action = "browse";
	if(damid == null)
	{
		damid = thisfolderid;
	}
	if(damid == "bookmarks")
	{
		action = "bookmarks";
		damid = 0;
	}
	else
	{
		action = "browse";
	}
	var urlparams = action+'/'+damid+'/';
	if(viewtype !== null)
	{
		urlparams = urlparams + viewtype+'/';
	}
	$.ajax({
		type: 'post',
		url: '/digital-asset-manager/assets/'+urlparams,
		beforeSend: function(xhr) {
			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		},
		success: function(response) {
			if (response.error) {
				alert(response.error);
				console.log(response.error);
			}
			if (response.content) {
				$('#pagination-container').html(response.content);
			}
		},
		error: function(e) {
			/*alert("An error occurred: " + e.responseText.message);
			console.log(e); /**/
		},
		dataType: 'json',
		global: false
	});
	thisfolderid = damid;
}

function gotoAFolder(damid, viewtype, settype)
{
	var addyadds = damid+'/'+viewtype+'/';
	if(settype == 1)
	{
		addyadds += 'setview'+'/';
	}
	$.ajax({
		type: 'get',
		url: '/digital-asset-manager/assets/browse/'+addyadds,
		beforeSend: function(xhr) {
			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		},
		success: function(response) {
			if (response.error) {

				console.log(response.error);
			}
			if (response.content) {
				$('#myLayout ui-layout-center').html(response.content);
				folderid = thisid;
			}
		},
		error: function(e) {
			alert("An error occurred: " + e.responseText.message);
			console.log(e);
		}
	});
}

function addAsset(parent_id, formdata, action)
{
			$.ajax({
				type: 'post',
				url: action+'/'+parent_id,
				data: formdata,
			   processData: false,  // tell jQuery not to process the data
			   contentType: false,   // tell jQuery not to set contentType
				beforeSend: function(xhr){
						 $(".se-pre-con").fadeIn("slow");
					},
				success: function (result, status, xhr) {
					$(".se-pre-con").fadeOut("slow");
					if(result._message["0"].message != null)
					{
						$(".validateTips").html(result._message["0"].message);
					}
					/*if(result.asset['errors'] != null)
					{
						$(".validateTips").html('');
					} /**/
					if(result.asset.id != null)
					{
						$(".successcheck").fadeIn("slow");
						$(".successcheck").fadeOut("slow");
						addfolderdialog.dialog( "close" );
						gotoFolder(parent_id);
						return true;
					}
				},
				error: function (xhr, status, error) {
					 $(".se-pre-con").fadeOut("slow");
				},
				complete : function (xhr, status) {
					
					 $(".se-pre-con").fadeOut("slow");
				}
			});
			

		return false;
}

function addBookmark(damid = null)
{
	if(damid == null)
	{
		return false;
	}
	
	var adddata = '{ "child_asset_id":'+damid+', "collection_type":"bookmark" }';
	var myData = JSON.parse(adddata);
	$.ajax({
		type: 'post',
		url: '/digital-asset-manager/CollectedAssets/add/',
		data: myData,
		beforeSend: function(xhr) {
			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		   $(".se-pre-con").fadeIn("slow");
		},
		success: function(response) {
			$(".se-pre-con").fadeOut("slow");
			if (response.error) {
				alert(response.error);
				console.log(response.error);
			}					
			if(response.collectedAsset.id != null)
			{
				$(".successcheck").fadeIn("slow");
				$(".successcheck").fadeOut("slow");
				return true;
			}
		},
		error: function(e) {
			alert("An error occurred: " + e.responseText.message);
			console.log(e);
			$(".se-pre-con").fadeOut("slow");
		},
		dataType: 'json',
		global: false
	});
}
function camelCaseToStr(camCaseStr)
{
	camCaseStr = camCaseStr.replace(/^#/, '');
	camCaseStr = camCaseStr.replace(/\B([A-Z])/g, ' $1');
	return camCaseStr;
}

function uniqueArrPush(inarr = [], newstr)
{
	if(jQuery.inArray(newstr, inarr) == -1)
	{
		inarr.push(newstr);
	}
	return inarr;
}


function addToCollection(folderid = null, damid = null)
{
	if(damid == null || folderid == null)
	{
		return false;
	}
	
	var adddata = '{ "asset_id":'+folderid+', "child_asset_id":'+damid+', "collection_type":"link" }';
	var myData = JSON.parse(adddata);
	$.ajax({
		type: 'post',
		url: '/digital-asset-manager/CollectedAssets/add/',
		data: myData,
		beforeSend: function(xhr) {
			xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		   $(".se-pre-con").fadeIn("slow");
		},
		success: function(response) {
			$(".se-pre-con").fadeOut("slow");
			if (response.error) {
				alert(response.error);
				console.log(response.error);
			}					
			if(response.collectedAsset.id != null)
			{
				$(".successcheck").fadeIn("slow");
				$(".successcheck").fadeOut("slow");
				return true;
			}
		},
		error: function(e) {
			alert("An error occurred: " + e.responseText.message);
			console.log(e);
			$(".se-pre-con").fadeOut("slow");
		},
		dataType: 'json',
		global: false
	});
}
