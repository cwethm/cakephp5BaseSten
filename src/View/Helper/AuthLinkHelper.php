<?php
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

use Cake\Utility\Hash;
use Cake\View\Helper\HtmlHelper;
use Usermgmt\View\Helper\UserAuthHelper;

/**
 * AuthLink helper
 *
 * @property \Usermgmt\View\Helper\UserAuthHelper $UserAuth
 */
class AuthLinkHelper extends HtmlHelper
{
    /**
     * @var array<string>
     */
    public array $helpers = ['Usermgmt.UserAuth', 'Url'];

    /**
     * Parse a string URL into an array.
     *
     * @param string|null $url The URL string to parse.
     * @return array<string, string>|false
     */
    public function parseStrUrlToArray(?string $url = null): array|false
    {
        if (empty($url) || !is_string($url)) {
            return false;
        }
        $temparr = explode('/', $url, 4);
        $newarr = [];
        $countedelements = count($temparr);

        switch ($countedelements) {
            case 0:
                return false;
            case 4:
                $newarr['moreparams'] = $temparr[3];
            // no break
            case 3:
                $newarr['plugin'] = $temparr[2];
            // no break
            case 2:
                $newarr['action'] = $temparr[1];
            // no break
            case 1:
                $newarr['controller'] = $temparr[0];
                break;
            default:
                $newarr['controller'] = '/';
                break;
        }

        return $newarr;
    }

    /**
     * Generate a link if the target url is authorized for the logged in user
     *
     * @param string $title link's title.
     * @param string|array<string, mixed>|null $url url that the user is making request.
     * @param array<string, mixed> $options Array with option data. Extra options include
     * 'before' and 'after' to quickly inject some html code in the link, like icons etc
     * 'allowed' to manage if the link should be displayed, default is null to check isAuthorized
     * @return string
     */
    public function link($title, $url = null, array $options = []): string
    {
        $linkOptions = $options;
        unset($linkOptions['before'], $linkOptions['after'], $linkOptions['allowed']);
        $allowed = Hash::get($options, 'allowed');

        if ($allowed === false) {
            return '';
        }
        if ($allowed === true || $this->isAuthorized($url)) {
            return parent::link($title, $url, $linkOptions);
        }

        return '';
    }

    /**
     * Returns true if the target url is authorized for the logged in user
     *
     * @param string|array<string, mixed>|null $url url that the user is making request.
     * @param array<string, string|null> $arrurl Parsed URL array.
     * @return bool
     */
    public function isAuthorized(
        string|array|null $url = null,
        array $arrurl = ['controller' => null, 'action' => null, 'plugin' => null]
    ): bool {
        if (!is_array($url)) {
            $arrurl = $this->parseStrUrlToArray($url) ?: $arrurl;
        } else {
            if (!empty($url['controller'])) {
                $arrurl['controller'] = $url['controller'];
            }
            if (!empty($url['action'])) {
                $arrurl['action'] = $url['action'];
            }
            if (!empty($url['plugin'])) {
                $arrurl['plugin'] = $url['plugin'];
            }
        }

        return $this->UserAuth->HP($arrurl['controller'], $arrurl['action'], $arrurl['plugin']);
    }
}
