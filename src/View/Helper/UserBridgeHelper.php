<?php
declare(strict_types=1);

/* src/View/Helper/UserBridgeHelper.php (using other plugin's helpers) */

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
