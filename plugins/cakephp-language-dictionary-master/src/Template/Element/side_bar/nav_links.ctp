<?php
$backToUrl = html_entity_decode($finderoptions['backUrl']);
unset($finderoptions['backUrl']);
	echo '<ul class="navbar-nav nav flex-column bg-dark">';
		echo "<li>".$this->Form->postButton(__('<-- Back to Dictionary'), $backToUrl, [ 'data'=>$finderoptions, 'class' => 'ui-button', 'style' => 'margin-left: 55px;', 'escape'=>true, 'method'=>'post'])."</li>";
		echo  "<li class='nav-item'>".$this->Html->link("Lexicon Entry", '#edit-details-pane', ['class'=>'nav-link active', 'data-bs-toggle'=>'tab'])."</li>";
		echo"<li class='nav-item'>".$this->Html->link("Usage/Media", '#sense-media-pane', ['class'=>'nav-link', 'data-bs-toggle'=>'tab'])."</li>"; 
		echo"<li class='nav-item'>".$this->Html->link("VersionHistory", '#version-history-pane', ['class'=>'nav-link', 'data-bs-toggle'=>'tab'])."</li>"; 
		echo"<li class='nav-item'>".$this->Html->link("Comments", '#comments-pane', ['class'=>'nav-link', 'data-bs-toggle'=>'tab'])."</li>";
	echo '</ul>';
?>
