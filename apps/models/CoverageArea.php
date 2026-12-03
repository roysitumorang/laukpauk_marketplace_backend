<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\{Callback, PresenceOf, Uniqueness};

#[Source('coverage_area')]
class CoverageArea extends ModelBase {
	public $id;
	public $user_id;
	public $village_id;
	public $shipping_cost;
	public $created_by;
	public $created_at;
	public $updated_by;
	public $updated_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('user_id', User::class, 'id', [
			'alias'      => 'user',
			'foreignKey' => ['allowNulls' => false],
		]);
		$this->belongsTo('village_id', Village::class, 'id', [
			'alias'      => 'village',
			'foreignKey' => ['allowNulls' => false],
		]);
	}

	function setShippingCost($shipping_cost) {
		$this->shipping_cost = $this->getDI()->getFilter()->sanitize($shipping_cost, 'int', 0);
	}

	function validation() {
		$validator = new Validation;
		$validator->add(['user_id', 'village_id'], new PresenceOf([
			'message' => [
				'user_id'    => 'penjual harus diisi',
				'village_id' => 'kelurahan harus diisi',
			]
		]));
		$validator->add(['user_id', 'village_id'], new Uniqueness([
			'message' => 'kelurahan sudah ada',
		]));
		$validator->add('shipping_cost', new Callback([
			'callback' => fn($data) => filter_var($data->shipping_cost, FILTER_VALIDATE_INT) !== false && $data->shipping_cost >= 0,
			'message'  => 'ongkos kirim harus diisi angka, minimal 0',
		]));
		return $this->validate($validator);
	}
}