<!DOCTYPE html>
<html lang="en">
<head>
	<?php echo $this->Html->charset();?>
	<title><?php echo h($this->fetch('title'));
    ?> Cakephp 5.x User Management Premium Plugin with Twitter Bootstrap | Ektanjali Softwares</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<script language="javascript">
		var urlForJs="<?php echo SITE_URL;?>";
	</script>

	<?php
		echo $this->Html->meta('icon');

		/* Bootstrap CSS is taken from https://getbootstrap.com */
		echo $this->Html->css('/plugins/bootstrap/css/bootstrap.min.css?v=5.3.2');
		echo $this->Html->css('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css');

		/* Bootstrap Datepicker is taken from https://github.com/uxsolutions/bootstrap-datepicker */
		echo $this->Html->css('/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css?v=1.10.0');

		/* Bootstrap Datetimepicker is taken from https://github.com/smalot/bootstrap-datetimepicker */
		echo $this->Html->css('/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css?v=2.4.4');

		/* Select2 is taken from https://github.com/select2/select2/ */
		echo $this->Html->css('/plugins/select2/css/select2.css?v=4.1.0');

		echo  $this->Html->css('landing');

		echo  $this->Html->css('admin');
		echo  $this->Html->css('ldcss');

		echo $this->fetch('meta');
		?>
    <meta name="csrfToken" content="<?= $this->request->getAttribute('csrfToken') ?>">
		<?php
		echo $this->fetch('css');
		echo $this->fetch('script');
	?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<body>
		<div class="container-fluid">
			<div class="row" id='landing-header'>
				<div class='col col-xs-2'>
				</div>
				<div class='col col-xs-6'>
					<h1>CAS-STEN : Shared Teacher Education Network</h1>
					<h2>a chief atahm language project</h2>
				</div>
				<div class="col col-xs-4">
					<?php echo $this->Html->link($this->Html->image('logo.png', ['alt' => 'CAS', 'style' => 'width:65px']), '/', ['escape' => false]); ?>
				</div>
			</div>
			<div class="row bg-dark" style="background-color:#000000;min-height:23px;">
			<div class='col col-xs-12'>
			<?php echo $this->element('Usermgmt.header');  ?>
			</div>
		</div>
	</div>
		<div class="container-fluid">
			<?php echo $this->fetch('content'); ?>
			<div style="clear:both"></div>
		</div>
	<div id="footer">
		<div class="container">
				<p class="muted">Copyright &copy; <?php echo date('Y');?> CAS-STEN. All Rights Reserved. <a href="http://www.chiefatahm.com/" target='_blank'>Developed By T'selcéwtqen Clleq'mel'ten/Chief Atahm School</a>.</p>

					<?php
						if(EMPTY($this->UserAuth->isLogged()))
						{
						 	echo $this->Html->link('login', '/login');
						}
					?>
		</div>
	</div>


	<a href="#" class="back-to-top rounded text-center" id="back-to-top" style="display: none;">
		<i class="mdi mdi-chevron-up d-block"> </i>
	</a>

	<?php echo $this->element('Usermgmt.loader');?>

	<?php
		/* Jquery latest version is taken from http://jquery.com */
		echo $this->Html->script('/plugins/jquery-3.7.1.min.js');
		/* Bootstrap JS is taken from https://getbootstrap.com */
		echo $this->Html->script('/plugins/bootstrap/js/bootstrap.bundle.min.js?v=5.3.2');

		/* Bootstrap Datepicker is taken from https://github.com/uxsolutions/bootstrap-datepicker */
		echo $this->Html->script('/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js?v=1.10.0');

		/* Bootstrap Dateptimeicker is taken from https://github.com/smalot/bootstrap-datetimepicker */
		echo $this->Html->script('/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js?v=2.4.4');

		/* Bootstrap Typeahead is taken from https://github.com/biggora/bootstrap-ajax-typeahead */
		echo $this->Html->script('/plugins/bootstrap-ajax-typeahead/js/bootstrap-typeahead.js?v=0.0.6');

		/* Select2 is taken from https://github.com/select2/select2/ */
		echo $this->Html->script('/plugins/select2/js/select2.min.js?v=4.1.0');

		/* Usermgmt Plugin JS */
		echo $this->Html->script('/usermgmt/js/ajax.validation.js?q='.QRDN);

		echo $this->Html->script('https://cdn.jsdelivr.net/npm/toastify-js');
		echo $this->Html->script('/js/metadata.js');
	?>

	<?= $this->Html->script('/js/_core/csrf-token.js') ?>
	<?= $this->Html->script('/js/_core/toast-manager.js') ?>
	<?= $this->Html->script('/js/core/ComponentRegistry.js') ?>
	<?= $this->Html->script('/js/core/CsrfTokenProvider.js') ?>
	<?= $this->Html->script('/js/core/RequestState.js') ?>
	<?= $this->Html->script('/js/core/FragmentUpdater.js') ?>
    <?= $this->Html->script('/js/core/FormDirtyState.js') ?>
	<?= $this->Html->script('/js/bindings/AjaxFormBinding.js') ?>
	<?= $this->Html->script('/js/bindings/ModalBinding.js') ?>
	<?= $this->Html->script('/js/bindings/DependentFieldBinding.js') ?>
	<?= $this->Html->script('/js/bindings/ValidationFocusBinding.js') ?>
    <?= $this->Html->script('/js/bindings/ConflictRecoveryBinding.js') ?>
	<?= $this->Html->script('/js/bindings/CollectionRefreshBinding.js') ?>
	<?= $this->Html->script('/js/DOMMutationBinder.js') ?>



	<?= $this->element('dynamic_modal') ?>
	<?php if ($this->Flash->render('success')): ?>
	    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
	        <?= $this->Flash->render('success') ?>
	    </div>
	<?php endif; ?>

	<?php if ($this->Flash->render('error')): ?>
	    <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert">
	        <?= $this->Flash->render('error') ?>
	    </div>
	<?php endif; ?>

<!-- <?= $this->ToastManager->renderToast('successToast', __('Detached successfully!'), 'success') ?>
<?= $this->ToastManager->renderToast('errorToast', __('Error detaching media!'), 'danger') ?> -->

	<script type="text/javascript">
		$(document).on('click', '.play-preview-btn', function () {
		    let audioSrc = $(this).data('audio');
		    let player = new Audio(audioSrc);
		    player.play();
		});
	</script>
		<?php echo $this->element('Usermgmt.message_notification'); ?>
	</body>
</html>
