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
    public function initialize(): void
    {
        parent::initialize();

        // Call the initializeUI method from UIViewTrait
        //  $this->initializeUI();

        $this->loadHelper('Html', [
            'className' => 'BootstrapUI.Html',
        ]);
        $this->loadHelper('Form', [
            'className' => 'BootstrapUI.Form',
        ]);
        $this->loadHelper('Paginator', [
            'className' => 'BootstrapUI.Paginator',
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
