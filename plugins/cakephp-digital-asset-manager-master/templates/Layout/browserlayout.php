<?php	
	// users info from session.
	$session = $this->request->session();
?><!DOCTYPE html>
<html>
<head lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<title>STEN file browser</title>


	<!-- Include our stylesheet -->
	 
	<?php 

	echo $this->Html->css('//maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css'); 
	echo $this->Html->css('DigitalAssetManager.layout');
	echo $this->Html->css('DigitalAssetManager.jquery-ui');  
	echo $this->Html->css('DigitalAssetManager.dialog'); 
	echo $this->Html->css('DigitalAssetManager.scrollbars');   

   echo $this->Html->css('DigitalAssetManager.hmenu'); 
	echo $this->Html->css("//fonts.googleapis.com/css?family=Gloria+Hallelujah");
	echo $this->Html->css("//fonts.googleapis.com/icon?family=Material+Icons");
	echo $this->Html->css("//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css");
	echo $this->Html->css("//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css");
   echo $this->Html->css('jquery.tagit');
	echo $this->Html->css('DigitalAssetManager.dropzone');
	echo $this->Html->css('//vjs.zencdn.net/6.2.8/video-js.css');
   echo $this->Html->css('DigitalAssetManager.pink.flag/css/jplayer.pink.flag'); 
	echo $this->Html->css('DigitalAssetManager.jquery.contextMenu');
	echo $this->Html->css('DigitalAssetManager.styles');
	
	echo $this->Html->script("DigitalAssetManager.jquery");
	echo $this->Html->script("//maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js");
	echo $this->Html->script("DigitalAssetManager.jquery-ui");
 	echo $this->Html->script("DigitalAssetManager.jquery.layout");
 	echo $this->Html->script("//cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js");
	echo $this->Html->script("//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js");
	echo $this->Html->script("//cdnjs.cloudflare.com/ajax/libs/clipboard.js/1.7.1/clipboard.min.js");
	echo $this->Html->script("tag-it");
	echo $this->Html->script("DigitalAssetManager.dropzone");
	echo $this->Html->script("//vjs.zencdn.net/6.2.8/video.js");
	echo $this->Html->script("	//cdn.jsdelivr.net/npm/amplitudejs@3.2.0/dist/amplitude.js");
	echo $this->Html->script("DigitalAssetManager.jquery.jplayer");
	echo $this->Html->script("DigitalAssetManager.scripts");
	echo $this->Html->script("DigitalAssetManager.jquery.ui.position");
	echo $this->Html->script("DigitalAssetManager.jquery.contextMenu");
	
	echo $this->fetch('css');
	echo $this->fetch('script');
	
	$this->Html->script('DigitalAssetManager.jquery', ['block' => 'scriptBottom']);
	$this->Html->script('DigitalAssetManager.jquery-ui', ['block' => 'scriptBottom']);
 	$this->Html->script('DigitalAssetManager.jquery.layout', ['block' => 'scriptBottom']);
 	$this->Html->script('//cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js', ['block' => 'scriptBottom']);
	$this->Html->script('//maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js', ['block' => 'scriptBottom']);
	?>
<?php  echo $this->CKEditor->loadJs(); ?>
</head>
<body>
    <?= $this->Flash->render() ?>
	<?php echo $this->Flash->render('auth'); ?>
<script>
//paste this code under head tag or in a seperate js file.
	// Wait for window load
	$(window).load(function() {
		// Animate loader off screen
		$(".se-pre-con").fadeOut("slow");
	});
var thisfolderid = <?php if(!EMPTY($asset['id'])) { echo $asset['id']; } else { echo 0; }  ?>;
var viewtype = "<?php if(!EMPTY($viewtype)) { echo $viewtype; } else { echo 0; }  ?>";
var homefolderid = "<?php if(!EMPTY($homefolder)) { echo $homefolder->id; } else { echo 0; }  ?>";
</script>   
 <div class="se-pre-con"><h1>PLEASE WAIT</h1><h2>working on your request</h2><h3>Browser is Busy</h3></div>
 <div class="successcheck"><h1>horay</h1></div>
<?php echo $this->fetch('content'); ?>

<?= $this->fetch('scriptBottom') ?>
</body>
</html>
