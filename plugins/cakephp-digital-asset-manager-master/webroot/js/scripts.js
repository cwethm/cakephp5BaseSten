function setFileField(field, value, furl, thistype)
{
	if(field !='field')
	{
		var ext = value.substr(value.lastIndexOf('.') + 1);
		var thisfield = "#"+field;
		var thisthumb = "#"+field+"thumb";
		var thispreviewname = field+"name";
		if(thistype == 'png' || thistype == 'jpg' || thistype == 'gif' || thistype == 'Image')
		{
			window.opener.$(thisthumb).attr("src", "/damplugin/images/view/"+value);
		}
		else
		{
			window.opener.$(thisthumb).html("<font color='red'>"+furl+" file is selected, press add button to complete</font>");
		}
		window.opener.$(thisfield).val( value );
	}
	else
	{
		window.opener.CKEDITOR.tools.callFunction( CKEditorFuncNum , furl [, data] );
	}
	window.close();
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
};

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
	
	var adddata = '{ "asset_id":'+homefolderid+', "child_asset_id":'+damid+', "collection_type":"bookmark" }';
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
