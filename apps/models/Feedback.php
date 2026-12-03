<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\PresenceOf;

#[Source('feedbacks')]
class Feedback extends ModelBase {
	public $id;
	public $content;
	public $created_by;
	public $created_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('created_by', User::class, 'id', [
			'alias'    => 'user',
			'reusable' => true,
		]);
	}

	function validation() {
		$validator = new Validation;
		$validator->add('content', new PresenceOf([
			'message' => 'feedback harus diisi',
		]));
		return $this->validate($validator);
	}
}
