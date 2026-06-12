function setFileField(field, value, url, thistype)
{
	var ext = value.substr(value.lastIndexOf('.') + 1);
	var thisfield = "#"+field;
	var thisthumb = "#"+field+"thumb";
	if(thistype == 'png' || thistype == 'jpg' || thistype == 'gif')
	{
		window.opener.$(thisthumb).attr("src", "/damplugin/images/view/"+value);
	}
	else
	{
		window.opener.$(thisthumb).attr("src", "/img/filedefault.png");
	}
	window.opener.$(thisfield).val( "/damplugin/images/view/"+value );
	window.close();
}


function ajaxPageChange(id, field)
{ 	
  $.ajax({
  url: "/damplugin/dams/browse/"+id+"/"+field,
})
  
}
