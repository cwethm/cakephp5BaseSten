<?php
namespace LanguageDictionary\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;

/**
 * LanguageTool component
 */
class LanguageToolComponent extends Component
{
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];
    
    public function filterParams($finderoptions)
    {
    	$filterParams = [];
		$passedData = [];
		if(!empty($finderoptions) ) 
		{
			if(!EMPTY($finderoptions))
			{
				$passedData = $finderoptions;
			} 
				$passedData['old_page'] = $passedData['page'];
			$pageplace = $passedData['page'];
			//unset($passedData['page']);
		}
		if(!EMPTY( $passedData['lexical_entries']['page']))
		{
			$passedData['old_page'] = $passedData['page'];
			$pageplace = $passedData['page'];
		}
		if(!EMPTY( $passedData['return_page']))
		{
			$passedData['page'] = $passedData['return_page'];
			$passedData['old_page'] = $passedData['return_page'];
			$pageplace = $passedData['return_page'];
			unset($passedData['return_page']);
		}
		unset($passedData['lexical_entries']['page']);		
		$filterParams['current'] = $pageplace;
			$concat = '&';
			foreach($passedData as $k=>$v) {
				// if(strtolower($k) != 'page' && strtolower($k) != 'forms%5Bpage%5D' && strtolower($k) != 'forms[page]' && strtolower($k) != 'formtab' && strtolower($k) != 'actionname' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bsort%5D' && strtolower($k) != '_method' && strtolower($k) != '_csrfToken') {
				if( strtolower($k) != 'formtab' && strtolower($k) != '_token' && strtolower($k) != 'actionname' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bdirection%5D' && strtolower($k) != 'forms%5Bsort%5D' && strtolower($k) != '_method' && strtolower($k) != '_csrfToken') {
					if(is_array($v)) 
					{
						/**/
						if(!EMPTY($v))
						{
							/**/
							foreach($v as $k1=>$v1) 
							{
								if(!EMPTY($v1)&& strtolower($k1) != '')
								{
									$arrvals = '';
									$arrvalcommas = '';
									if(is_array($v1))
									{
										foreach($v1 as $k2=>$v2)
										{
											if($k=='?' && !is_array($v2))
											{
												$filterParams[$k2] = $v2;
											}
											elseif($k!== $k1 && $k1!==$k2 && !is_array($v2)) 
											{
												$filterParams[$k1] = $v2;
											}
											$arrvals .= $arrvalcommas.$v2;
											$arrvalcommas = ',';
										}
									}
									else
									{
										if($k!==$k1 && $k1 !== $k2 && !is_array($v1))
										{
											$filterParams[$k1] = $v1;
										}
										$arrvals = $v1;
									}
									if(!EMPTY($arrvals))
									{	
										//$filterParams[$k][$k1] = $arrvals;
										//$addToUrl .= $concat.$k.'['.$k1.']='.$arrvals; 
										$concat = '&';
									} 
								}
							}
						}
						/**/
					} else {
						if(!EMPTY($v) && $k !== $v && !is_array($v))
						{
							$filterParams[$k] = $v;
							$concat = '&';
						}
					}
				}
			}
		}
		return $filterParams;
    }
	public function arrayFlatten($arr,$out=[])
	    {
			foreach( $arr as $item ) {
				if ( is_array( $item ) ) {
					$out = $this->arrayFlatten( $out, $this->arrayFlatten( $item ) );
				} else {
					$out[] = $item;
				}
			}
			return $out;
		}
}
