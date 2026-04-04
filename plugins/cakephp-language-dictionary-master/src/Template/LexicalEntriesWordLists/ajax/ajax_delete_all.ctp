<?php
/** /
/* delete
/**/
 echo $message;
$delids = explode(',', $message);
?>
<?php
/** /
<script>
	$(document).ready(function() {
		<?php
			foreach($delids as $delid)
			{
				echo "$('.entry-list-row[data-row-id=".$delid."]').remove();
				";
			}
		?>
	});
</script>
/**/