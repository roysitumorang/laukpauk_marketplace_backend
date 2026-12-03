<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Mvc\Model;

#[\AllowDynamicProperties]
#[Source('notification_recipient')]
class NotificationRecipient extends Model {
	public $notification_id;
	public $user_id;
	public $read_at;

	function initialize() {
		$this->belongsTo('notification_id', Notification::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
		$this->belongsTo('user_id', User::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
	}

	function read() {
		return $this->assign(['read_at' => $this->getDI()->getCurrentDatetime()->format('Y-m-d H:i:s')])->update();
	}
}