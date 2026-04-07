<?php
declare(strict_types=1);

namespace Usermgmt\View\Helper;

use Cake\View\Helper;
use Cake\View\View;

class TinymceHelper extends Helper {
	public array $helpers = ['Html', 'Form'];
	public $_script = false;

	/**
	 * Adds the tinymce.min.js file and constructs the options
	 *
	 * @param string $textAreaId field id
	 * @param string $presetOptions options of TinyMCE attributes for this textarea
	 * @return void
	 */
	public function generateEditor($textAreaId, $presetOptions) {
		if(!$this->_script) {
			// We don't want to add this every time, it's only needed once
			$this->_script = true;
			$this->Html->script('/plugins/tinymce/js/tinymce/tinymce.min', ['block'=>true]);
		}

		$presetOptions = "selector: '#".$textAreaId."',".$presetOptions;

		$this->Html->scriptStart(['block'=>true]);

		echo "tinyMCE.init({".$presetOptions."});";

		$this->Html->scriptEnd();
	}

	/**
	 * Creates a TinyMCE textarea.
	 *
	 * @param string $fieldName Name of a field, like this "Modelname.fieldname"
	 * @param array $htmlAttributes HTML attributes.
	 * @param array $tinymceOptions TinyMCE attributes for this textarea
	 * @param string $preset
	 * @return string An HTML textarea element with TinyMCE
	 */
	public function textarea($fieldName, $htmlAttributes=array(), $tinymceOptions=array(), $preset=null) {
		$htmlAttributes['type'] = 'textarea';

		$presetOptions = "";

		if(!empty($preset)) {
			$presetOptions = $this->preset($preset);
		}

		if(is_array($tinymceOptions)) {
			foreach($tinymceOptions as $key=>$value) {
				$presetOptions .= ",".$key.":'".$value."'";
			}

			$presetOptions = ltrim($presetOptions, ',');
		}

		if(isset($htmlAttributes['id'])) {
			$textAreaId = $htmlAttributes['id'];
		} else {
			$textAreaId = str_replace('_', '-', str_replace('.', '-', strtolower($fieldName)));
		}

		return $this->Form->control($fieldName, $htmlAttributes).$this->generateEditor($textAreaId, $presetOptions);
	}

	/**
	 * Creates a TinyMCE textarea.
	 *
	 * @param string $fieldName Name of a field, like this "Modelname.fieldname"
	 * @param array $htmlAttributes HTML attributes.
	 * @param array $tinymceOptions TinyMCE attributes for this textarea
	 * @param string $preset
	 * @return string An HTML textarea element with TinyMCE
	 */
	public function input($fieldName, $htmlAttributes=array(), $tinymceOptions=array(), $preset=null) {
		return $this->textarea($fieldName, $htmlAttributes, $tinymceOptions, $preset);
	}

	/**
	 * Creates a TinyMCE textarea.
	 *
	 * @param string $fieldName Name of a field, like this "Modelname.fieldname"
	 * @param array $htmlAttributes HTML attributes.
	 * @param array $tinymceOptions TinyMCE attributes for this textarea
	 * @param string $preset
	 * @return string An HTML textarea element with TinyMCE
	 */
	public function control($fieldName, $htmlAttributes=array(), $tinymceOptions=array(), $preset=null) {
		return $this->textarea($fieldName, $htmlAttributes, $tinymceOptions, $preset);
	}

	/**
	 * Creates a preset for Tinymce options
	 *
	 * @param string $name preset name
	 * @return string
	 */
	private function preset($name) {
		$preset = "";

		// Full Feature
		if($name == 'full' || $name == 'umcode') {
			$preset = "
				plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons accordion',
				editimage_cors_hosts: ['picsum.photos'],
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | accordion accordionremove | blocks fontfamily fontsize | bold italic underline strikethrough | align numlist bullist | link image | table media | lineheight outdent indent| forecolor backcolor removeformat | charmap emoticons | code fullscreen preview | save print | pagebreak anchor codesample | ltr rtl',
				autosave_ask_before_unload: true,
				autosave_interval: '30s',
				autosave_prefix: '{path}{query}-{id}-',
				autosave_restore_when_empty: false,
				autosave_retention: '2m',
				image_advtab: true,
				importcss_append: true,
				height: 600,
				image_caption: true,
				quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
				noneditable_class: 'mceNonEditable',
				toolbar_mode: 'sliding',
				contextmenu: 'link image table',
				content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'";
		}

		// Basic Feature
		if($name == 'basic') {
			$preset = "
				plugins: [
					'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
					'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
					'insertdatetime', 'media', 'table', 'help', 'wordcount'
				],
				toolbar: 'undo redo | blocks | ' +
				'bold italic backcolor | alignleft aligncenter ' +
				'alignright alignjustify | bullist numlist outdent indent | ' +
				'removeformat | help',
				content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'";
		}

		return $preset;
	}
}
