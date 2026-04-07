<?php
declare(strict_types=1);

namespace Usermgmt\Model\Table;

use Usermgmt\Model\Table\UsermgmtAppTable;

class ScheduledEmailRecipientsTable extends UsermgmtAppTable {

	public function initialize(array $config): void {
		$this->addBehavior('Timestamp');

		$this->belongsTo('Usermgmt.Users');

		$this->belongsTo('Usermgmt.ScheduledEmails');
	}
}
