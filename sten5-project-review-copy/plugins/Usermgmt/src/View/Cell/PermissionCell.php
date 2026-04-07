<?php
declare(strict_types=1);

namespace Usermgmt\View\Cell;

use Cake\View\Cell;

class PermissionCell extends Cell {
	public $helpers = ['Usermgmt.UserAuth'];
	public $viewobj = null;

	public function initialize(): void {
		$this->viewobj = $this->createView();
	}

	public function getPermissions() {
		$this->UserGroups = $this->fetchTable('Usermgmt.UserGroups');

		$permissions = [];

		if($this->viewobj->UserAuth->isLogged()) {
			$permissions = $this->UserGroups->getPermissions($this->viewobj->UserAuth->getGroupId());
		} else {
			$permissions = $this->UserGroups->getPermissions(GUEST_GROUP_ID);
		}

		return $permissions;
	}
}
