<?php
declare(strict_types=1);

namespace Usermgmt\Model\Table;

use Usermgmt\Model\Table\UsermgmtAppTable;
use Cake\Validation\Validator;

class UserDetailsTable extends UsermgmtAppTable {

	public function initialize(array $config): void {
		$this->addBehavior('Timestamp');

		$this->belongsTo('Usermgmt.Users');
	}

	public function validationForAddUser($validator) {
		return $validator;
	}

	public function validationForEditUser($validator) {
		/*$validator
			->add('cellphone', [
				'notBlank'=>[
					'rule'=>'notBlank',
					'message'=>__('Please enter cellphone no'),
					'last'=>true
				]
			]);*/

		return $validator;
	}

	public function validationForMultipleUsers($validator) {
		/*$validator
			->add('cellphone', [
				'notBlank'=>[
					'rule'=>'notBlank',
					'message'=>__('Please enter cellphone no'),
					'last'=>true
				]
			]);*/

		return $validator;
	}

	public function validationForEditProfile($validator) {
		/*$validator
			->add('cellphone', [
				'notBlank'=>[
					'rule'=>'notBlank',
					'message'=>__('Please enter cellphone no'),
					'last'=>true
				]
			]);*/

		return $validator;
	}
}
