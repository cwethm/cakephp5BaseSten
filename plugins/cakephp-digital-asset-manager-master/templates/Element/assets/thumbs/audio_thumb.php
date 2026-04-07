<?php 
$onclickcode = '$.stopSound();$.playSound("/files/'.$asset->media_asset['path'].'")';
echo "<button class='btn float-end' onclick='".html_entity_decode($onclickcode)."' style=''><i class='fa fa-play'></i></button>";
?>
