<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
#[Source('product_group_member')]
class ProductGroupMember extends ModelBase {
	public $product_group_id;
	public $product_id;
	public $created_by;
	public $created_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('product_group_id', ProductGroup::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
		$this->belongsTo('product_id', Product::class, 'id', [
			'foreignKey' => ['allowNulls' => false],
		]);
	}
}