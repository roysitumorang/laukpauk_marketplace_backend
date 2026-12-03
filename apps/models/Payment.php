<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Application\Models\Enum\PaymentStatus;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\Digit;
use Phalcon\Filter\Validation\Validator\InclusionIn;
use Phalcon\Filter\Validation\Validator\PresenceOf;
use Phalcon\Filter\Validation\Validator\Uniqueness;

#[Source('payments')]
class Payment extends ModelBase {
	const array STATUS = [
		PaymentStatus::Pending->value  => 'Menunggu Konfirmasi',
		PaymentStatus::Rejected->value => 'Ditolak',
		PaymentStatus::Accepted->value => 'Diterima',
	];

	public $id;
	public $user_id;
	public $bank_account_id;
	public $payer_bank;
	public $payer_account_number;
	public $amount;
	public $status;
	public $code;
	public $created_by;
	public $created_at;
	public $updated_by;
	public $updated_at;

	#[\Override]
	function initialize() {
		parent::initialize();
		$this->belongsTo('user_id', User::class, 'id', [
			'alias'    => 'user',
			'reusable' => true,
		]);
		$this->belongsTo('bank_account_id', BankAccount::class, 'id', [
			'alias'    => 'bankAccount',
			'reusable' => true,
		]);
	}

	function setPayerBank($payer_bank) {
		$this->payer_bank = $payer_bank;
	}

	function setPayerAccountNumber($payer_account_number) {
		$this->payer_account_number = $payer_account_number;
	}

	function setAmount($amount) {
		$this->amount = $amount;
	}

	function setStatus($status) {
		$this->status = $status;
	}

	#[\Override]
	function beforeValidationOnCreate() {
		parent::beforeValidationOnCreate();
		do {
			$this->code = random_int(111111, 999999);
			if (!static::findFirstByCode($this->code)) {
				break;
			}
		} while (1);
	}

	function validation() {
		$validator = new Validation;
		$validator->add(['payer_bank', 'payer_account_number', 'amount', 'status'], new PresenceOf([
			'message' => [
				'payer_bank'           => 'bank asal pembayaran harus diisi',
				'payer_account_number' => 'nomor rekening asal pembayaran harus diisi',
				'amount'               => 'jumlah pembayaran harus diisi',
				'status'               => 'status pembayaran harus diisi',
			],
		]));
		$validator->add(['payer_account_number', 'amount'], new Digit([
			'message' => [
				'payer_account_number' => 'nomor rekening asal pembayaran harus dalam bentuk angka',
				'amount'               => 'jumlah pembayaran harus dalam bentuk angka',
			],
		]));
		$validator->add('status', new InclusionIn([
			'message' => 'status pembayaran antara -1, 0 atau 1',
			'domain'  => array_keys(static::STATUS),
		]));
		$validator->add('code', new Uniqueness([
			'message' => 'kode pembayaran sudah ada',
		]));
		$validator->add('payer_bank', new InclusionIn([
			'domain'  => BankAccount::BANKS,
			'message' => 'bank asal transfer tidak valid',
		]));
		return $this->validate($validator);
	}

	function approve() {
		return $this->user->assign(['deposit' => $this->user->deposit + $this->amount])->update() && $this->assign(['status' => 1])->update();
	}

	function reject() {
		return $this->assign(['status' => -1])->update();
	}
}