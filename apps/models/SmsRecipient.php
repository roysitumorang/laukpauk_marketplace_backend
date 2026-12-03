<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
#[Source('sms_recipient')]
class SmsRecipient extends ModelBase {
	public $sms_id;
	public $user_id;
	public $mobile_phone;
	public $status;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('sms_id', Sms::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
		$this->belongsTo('user_id', User::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
	}
}