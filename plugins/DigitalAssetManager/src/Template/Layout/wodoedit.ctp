<html>
	<head>
		<!-- ... -->
		<?php
		echo $this->Html->script("DigitalAssetManager.wodotexteditor/wodotexteditor");
		echo $this->fetch('script');
		?>
		<!-- ... -->
	</head>

	<body>
		<!-- ... -->
		<?= $this->fetch('content') ?>
	</body>
</html>
