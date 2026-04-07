<?php
declare(strict_types=1);

namespace Usermgmt\View\Helper;

use Cake\View\Helper;
use Cake\View\View;

class SearchHelper extends Helper {
	public $viewobj;

	public function __construct(View $View, array $config = []) {
		parent::__construct($View, $config);

		$this->viewobj = $View;
	}

	public function searchForm($modelName, $options) {
		$output = $this->viewobj->element('Usermgmt.search_form', ['plugin'=>'Usermgmt', 'modelName'=>$modelName, 'options'=>$options]);

		return $output;
	}
}
