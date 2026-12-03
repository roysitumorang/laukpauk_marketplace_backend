<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
#[Source('message_recipients')]
class MessageRecipient extends ModelBase {
	public $id;
	public $message_id;
	public $user_id;
	public $read_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('message_id', Message::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
		$this->belongsTo('user_id', User::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
	}
}