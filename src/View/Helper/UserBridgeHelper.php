<?php
/* src/View/Helper/UserHelper.php (using other users helpers) */

namespace App\View\Helper;

use Cake\View\Helper;

class UserBridgeHelper extends Helper
{
    public $helpers = ['Usermgmt.UserAuth', , 'CakeDC/Users.AuthLink'];
 	
 	public function initialize()
    {
        parent::initialize();
        if ( !EMPTY($this->Plugins('CakeDC/Users')) ) {
            $this->loadHelper('CakeDC/Users.User');
        }
    }
}
