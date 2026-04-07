<?php
declare(strict_types=1);

namespace Usermgmt\Model\Table;

use Usermgmt\Model\Table\UsermgmtAppTable;
use Cake\Validation\Validator;

class StaticPagesTable extends UsermgmtAppTable {

	public function initialize(array $config): void {
		$this->addBehavior('Timestamp');
	}

	public function validationForAdd($validator) {
		$validator
			->add('page_name', [
				'notBlank'=>[
					'rule'=>'notBlank',
					'message'=>__('Please enter page name'),
					'last'=>true
				]
			])

			->add('url_name', [
				'notBlank'=>[
					'rule'=>'notBlank',
					'message'=>__('Please enter page url'),
					'last'=>true
				],
				'unique'=>[
					'rule'=>'validateUnique',
					'provider'=>'table',
					'message'=>__('This url name already exist')
				]
			])

			->add('page_content', [
				'notBlank'=>[
					'rule'=>'notBlank',
					'message'=>__('Please enter page content'),
					'last'=>true
				]
			]);

		return $validator;
	}
}
