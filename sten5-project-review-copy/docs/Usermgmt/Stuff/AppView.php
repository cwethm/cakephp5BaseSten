<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

class AppView extends View {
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

		/* user management plugin helpers */
		$this->addHelper('Usermgmt.UserAuth');
		$this->addHelper('Usermgmt.Tinymce');
		$this->addHelper('Usermgmt.Ckeditor');
		$this->addHelper('Usermgmt.Image');
		$this->addHelper('Usermgmt.Search');
    }
}
