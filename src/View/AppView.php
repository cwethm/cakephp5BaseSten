<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

class AppView extends View
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like adding helpers.
     *
     * e.g. `$this->addHelper('Html');`
     *
     * @return void
     */
    public function initialize(): void {
		parent::initialize();

        // Call the initializeUI method from UIViewTrait
        //  $this->initializeUI();

		 $this->loadHelper('Html', [
		       'className' => 'BootstrapUI.Html',
		]);
		 $this->loadHelper('Form', [
		       'className' => 'BootstrapUI.Form',
		]);
        // BootstrapUI renders disabled prev/next as href-less links with a prohibited aria-label
        // (axe aria-prohibited-attr) and hides their text, so render them as inactive text instead.
        // BootstrapUI reads these from helper config, so setTemplates() would not override them.
        $disabledPage = '<li class="page-item disabled">'
            . '<span class="page-link" aria-disabled="true">{{text}}</span></li>';
        $this->loadHelper('Paginator', [
            'className' => 'BootstrapUI.Paginator',
            'templates' => [
                'prevDisabled' => $disabledPage,
                'nextDisabled' => $disabledPage,
            ],
        ]);
		$this->loadHelper('Flash', [
		        'className' => 'BootstrapUI.Flash',
   		 ]);
		$this->loadHelper('ToastManager', [
		        'className' => 'LemonTools.ToastManager',
   		 ]);
		// $this->loadHelper('DigitalAssetManager.DigitalAsset');

		$this->loadHelper('LemonTools.ModalLauncher');
		// $this->loadHelper('LemonTools.DynamicForm');

	    $this->loadHelper('Templating.Icon');

		// $this->loadHelper('FileStorage.Image');

		/* user management plugin helpers */
		$this->addHelper('Usermgmt.UserAuth');
		$this->addHelper('Usermgmt.Tinymce');
		$this->addHelper('Usermgmt.Ckeditor');
		// $this->addHelper('Usermgmt.Image');
		$this->addHelper('Usermgmt.Search');
    }
}
