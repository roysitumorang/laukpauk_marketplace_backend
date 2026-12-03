<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\{InclusionIn, PresenceOf, Uniqueness};

#[Source('cities')]
class City extends ModelBase {
	const array TYPES = ['Kabupaten', 'Kota'];

	public $id;
	public $province_id;
	public $type;
	public $name;
	public $created_by;
	public $created_at;
	public $updated_by;
	public $updated_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('province_id', Province::class, 'id', [
			'alias'    => 'province',
			'reusable' => true,
		]);
		$this->hasMany('id', Subdistrict::class, 'city_id', [
			'alias'      => 'subdistricts',
			'foreignKey' => [
				'message' => 'kota / kabupaten tidak dapat dihapus karena memiliki kecamatan',
			],
		]);
	}

	function onConstruct() {
		$this->_filter = $this->getDI()->getFilter();
	}

	function setType($type) {
		$this->type = $this->_filter->sanitize($type, ['string', 'trim']);
	}

	function setName($name) {
		$this->name = $this->_filter->sanitize($name, ['string', 'trim']);
	}

	function validation() {
		$validator = new Validation;
		$validator->add(['name', 'type'], new PresenceOf([
			'message' => [
				'name' => 'nama harus diisi',
				'type' => 'tipe harus diisi',
			],
		]));
		$validator->add('type', new InclusionIn([
			'message' => 'tipe yang valid ' . implode(' atau ', static::TYPES),
			'domain'  => static::TYPES,
		]));
		$validator->add(['province_id', 'name', 'type'], new Uniqueness([
			'convert' => function(array $values) : array {
				$values['name'] = strtolower($values['name']);
				return $values;
			},
			'message' => 'kabupaten / kota sudah ada',
		]));
		return $this->validate($validator);
	}
}