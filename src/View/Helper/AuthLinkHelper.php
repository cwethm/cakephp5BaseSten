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
use Cake\View\Helper;
use Cake\View\Helper\HtmlHelper;
use Usermgmt\View\Helper\UserAuthHelper;

/**
 * AuthLink helper
 */
class AuthLinkHelper extends HtmlHelper
{ 
    public $helpers = ['Usermgmt.UserAuth', 'Url'];
    
	public function parseStrUrlToArray($url = null)
	{
		if(EMPTY($url) || !is_string($url) )
		{
			return false;
		}
		$temparr = explode('/', $url, 4);
		$newarr = array();
		$countedelements = count($temparr);
		
		switch($countedelements)
		{
			case 0:
				return false;
				break;
			case 4:
				$newarr['moreparams'] = $temparr[3]; 
			case 3:
				$newarr['plugin'] = $temparr[2]; 
			case 2:
				$newarr['action'] = $temparr[1]; 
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
     * @param string|array|null $url url that the user is making request.
     * @param array $options Array with option data. Extra options include
     * 'before' and 'after' to quickly inject some html code in the link, like icons etc
     * 'allowed' to manage if the link should be displayed, default is null to check isAuthorized
     * @return string|bool
     */
    public function link($title, $url = null, array $options = [])
    {
        $linkOptions = $options;
        unset($linkOptions['before'], $linkOptions['after'], $linkOptions['allowed']);
        $allowed = Hash::get($options, 'allowed');

        if ($allowed === false) {
            return false;
        }
        if ($allowed === true || $this->isAuthorized($url)) {
            return parent::link($title, $url, $linkOptions);
            /** /
              return Hash::get($options, 'before') .
                parent::link($title, $url, $linkOptions) .
                Hash::get($options, 'after'); 
            /**/
        }

        return false;
    }

    /**
     * Returns true if the target url is authorized for the logged in user
     *
     * @param string|array|null $url url that the user is making request.
     * @return bool
     */
    public function isAuthorized($url = null, array $arrurl = ['controller'=>null,'action'=>null,'plugin'=>null])
    {
    	if(!is_array($url))
    	{
			$arrurl = $this->parseStrUrlToArray($url);
		}
		else
		{
			if(!EMPTY($url['controller'])){$arrurl['controller']=$url['controller'];}
			if(!EMPTY($url['action'])){$arrurl['action']=$url['action'];}
			if(!EMPTY($url['plugin'])){$arrurl['plugin']=$url['plugin'];}
		}
		return $this->UserAuth->HP($arrurl['controller'], $arrurl['action'], $arrurl['plugin']);
    }
}
