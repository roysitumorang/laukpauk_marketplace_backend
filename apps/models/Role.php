<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
#[Source('roles')]
class Role extends ModelBase {
	const int ANONYMOUS   = 0;
	const int SUPER_ADMIN = 1;
	const int ADMIN       = 2;
	const int MERCHANT    = 3;
	const int BUYER       = 4;

	public $id;
	public $name;
	public $description;
	public $created_by;
	public $created_at;
	public $updated_by;
	public $updated_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->hasMany('id', User::class, 'role_id', ['alias' => 'users']);
	}
}