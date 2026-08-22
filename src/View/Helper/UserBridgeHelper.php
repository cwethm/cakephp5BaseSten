<?php
/* src/View/Helper/UserHelper.php (using other users helpers) */

namespace App\View\Helper;

use Cake\View\Helper;

/**
 * @extends Helper<\Cake\View\View>
 */
class UserBridgeHelper extends Helper
{
    /**
     * @var array<string>
     */
    public array $helpers = ['Usermgmt.UserAuth'];
}
