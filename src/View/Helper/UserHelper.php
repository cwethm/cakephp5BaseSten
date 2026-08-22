<?php
declare(strict_types=1);

/**
 * Copyright 2010 - 2017, Cake Development Corporation (https://www.cakedc.com)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright 2010 - 2017, Cake Development Corporation (https://www.cakedc.com)
 * @license MIT License (http://www.opensource.org/licenses/mit-license.php)
 */

namespace App\View\Helper;

use Cake\View\Helper;

/**
 * User helper
 *
 * @extends \Cake\View\Helper<\Cake\View\View>
 * @property \Cake\View\Helper\HtmlHelper $Html
 * @property \Cake\View\Helper\FormHelper $Form
 * @property \App\View\Helper\AuthLinkHelper $AuthLink
 */
class UserHelper extends Helper
{
    /**
     * @var array<string>
     */
    public array $helpers = ['Html', 'Form', 'AuthLink'];

    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    /**
     * Logout link
     *
     * @param string|null $message logout message info.
     * @param array<string, mixed> $options Array with option data.
     * @return string
     */
    public function logout(?string $message = null, array $options = []): string
    {
        return $this->AuthLink->link(
            empty($message) ? __d('Usermgmt/Users', 'Logout') : $message,
            ['plugin' => 'Usermgmt/Users', 'controller' => 'Users', 'action' => 'logout'],
            $options,
        );
    }

    /**
     * Welcome display
     *
     * @return string|null
     */
    public function welcome(): ?string
    {
        $userId = $this->getView()->getRequest()->getSession()->read('Auth.User.id');
        if (empty($userId)) {
            return null;
        }

        $session = $this->getView()->getRequest()->getSession();
        $name = $session->read('Auth.User.first_name') ?: $session->read('Auth.User.username');
        $label = __d('Usermgmt/Users', '{0}', $this->AuthLink->link($name, '/myprofile'));

        return $this->Html->tag('span', $label, ['class' => 'welcome']);
    }

    /**
     * get logged in user_id
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        $userId = $this->getView()->getRequest()->getSession()->read('Auth.User.id');
        if (empty($userId)) {
            return null;
        }

        return (int)$userId;
    }

    /**
     * Generate a link if the target url is authorized for the logged in user
     *
     * @deprecated Since 3.2.1. Use AuthLinkHelper::link() instead
     *
     * @param string $title link's title.
     * @param string|array<string, mixed>|null $url url that the user is making request.
     * @param array<string, mixed> $options Array with option data.
     * @return string
     */
    public function link(string $title, string|array|null $url = null, array $options = []): string
    {
        trigger_error(
            'UserHelper::link() deprecated since 3.2.1. Use AuthLinkHelper::link() instead',
            E_USER_DEPRECATED,
        );

        return $this->AuthLink->link($title, $url, $options);
    }

    /**
     * Returns true if the target url is authorized for the logged in user
     *
     * @deprecated Since 3.2.1. Use AuthLinkHelper::link() instead
     *
     * @param string|array<string, mixed>|null $url url that the user is making request.
     * @return bool
     */
    public function isAuthorized(string|array|null $url = null): bool
    {
        trigger_error(
            'UserHelper::isAuthorized() deprecated since 3.2.1. Use AuthLinkHelper::isAuthorized() instead',
            E_USER_DEPRECATED,
        );

        return $this->AuthLink->isAuthorized($url);
    }
}
