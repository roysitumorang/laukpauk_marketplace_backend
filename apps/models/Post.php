<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Support\Helper\Str\Friendly;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\PresenceOf;
use Phalcon\Filter\Validation\Validator\Uniqueness;

#[Source('posts')]
class Post extends ModelBase {
	public $id;
	public $post_category_id;
	public $permalink;
	public $subject;
	public $body;
	public $created_by;
	public $created_at;
	public $updated_by;
	public $updated_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->keepSnapshots(true);
		$this->belongsTo('post_category_id', PostCategory::class, 'id', [
			'alias'    => 'category',
			'reusable' => true,
		]);
	}

	function setSubject($subject) {
		$this->subject = $subject;
	}

	function setBody($body) {
		$this->body = $body;
	}

	function validation() {
		$validator = new Validation;
		$validator->add(['subject', 'body'], new PresenceOf([
			'message' => [
				'subject' => 'judul harus diisi',
				'body'    => 'konten harus diisi'
			],
		]));
		$validator->add('subject', new Uniqueness([
			'message' => 'judul sudah ada',
		]));
		return $this->validate($validator);
	}

	function beforeSave() {
		if (!$this->permalink) {
			// subject is stored HTML-encoded by the "string" sanitizer; "&" separates words like any punctuation
			$this->permalink = new Friendly()(html_entity_decode((string) $this->subject, ENT_QUOTES | ENT_HTML5), replace: ['&']);
		}
	}
}