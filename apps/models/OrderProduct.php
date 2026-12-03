<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Db\Enum as Db;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\{Digit, PresenceOf};

#[Source('order_product')]
class OrderProduct extends ModelBase {
	public $id;
	public $parent_id;
	public $order_id;
	public $sale_package_id;
	public $product_id;
	public $name;
	public $price;
	public $stock_unit;
	public $quantity;
	public $created_by;
	public $created_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('order_id', Order::class, 'id', [
			'alias'      => 'order',
			'reusable'   => true,
			'foreignKey' => [
				'allowNulls' => false,
				'message'    => 'order tidak ditemukan',
			],
		]);
		$this->belongsTo('parent_id', OrderProduct::class, 'id', [
			'alias'    => 'parent',
			'reusable' => true,
		]);
		$this->hasMany('id', OrderProduct::class, 'parent_id', [
			'alias' => 'children',
		]);
		$this->belongsTo('sale_package_id', SalePackage::class, 'id', [
			'alias'    => 'salePackage',
			'reusable' => true,
		]);
		$this->belongsTo('product_id', Product::class, 'id', [
			'alias'    => 'product',
			'reusable' => true,
		]);
	}

	function validation() {
		$validator = new Validation;
		$validator->add(['name', 'price', 'stock_unit', 'quantity'], new PresenceOf([
			'message' => [
				'name'       => 'nama produk harus diisi',
				'price'      => 'harga satuan harus diisi',
				'stock_unit' => 'satuan harus diisi',
				'quantity'   => 'jumlah harus diisi',
			],
		]));
		$validator->add(['price', 'quantity'], new Digit([
			'message' => [
				'price'    => 'harga satuan harus dalam angka',
				'quantity' => 'jumlah harus dalam angka',
			],
		]));
		return $this->validate($validator);
	}

	function afterCreate() {
		if (!$this->sale_package_id) {
			return;
		}
		$result = $this->getDI()->getDb()->query(<<<QUERY
			SELECT
				c.id,
				c.name,
				c.stock_unit,
				b.price,
				b.published,
				a.quantity
			FROM
				sale_package_product a
				JOIN user_product b ON a.user_product_id = b.id
				JOIN products c ON b.product_id = c.id
			WHERE
				a.sale_package_id = {$this->sale_package_id}
QUERY
		);
		$result->setFetchMode(Db::FETCH_OBJ);
		while ($item = $result->fetch()) {
			$order_product = new static;
			$order_product->assign([
				'parent_id'       => $this->id,
				'order_id'        => $this->order_id,
				'sale_package_id' => null,
				'product_id'      => $item->id,
				'name'            => $item->name,
				'price'           => $item->price,
				'stock_unit'      => $item->stock_unit,
				'quantity'        => $item->quantity * $this->quantity,
				'created_by'      => $this->created_by,
				'created_at'      => $this->created_at,
			])->create();
		}
	}
}