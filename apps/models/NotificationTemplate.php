<?php

namespace Application\Models;

use Phalcon\Annotations\Models\MetaData\Source;
use Phalcon\Filter\Validation;
use Phalcon\Filter\Validation\Validator\PresenceOf;
use Phalcon\Filter\Validation\Validator\Uniqueness;

#[Source('notification_templates')]
class NotificationTemplate extends ModelBase {
	public $id;
	public $name;
	public $title;
	public $admin_target_url;
	public $merchant_target_url;
	public $old_mobile_target_url;
	public $new_mobile_target_url;
	public $created_by;
	public $created_at;
	public $updated_by;
	public $updated_at;



	function setName($name) {
		$this->name = $this->sanitize($name, ['string', 'trim']);
	}

	function setTitle($title) {
		$this->title = $this->sanitize($title, ['string', 'trim']);
	}

	function setAdminTargetUrl($admin_target_url) {
		$this->admin_target_url = $this->sanitize($admin_target_url, ['string', 'trim']);
	}

	function setMerchantTargetUrl($merchant_target_url) {
		$this->merchant_target_url = $this->sanitize($merchant_target_url, ['string', 'trim']);
	}

	function setOldMobileTargetUrl($old_mobile_target_url) {
		$this->old_mobile_target_url = $this->sanitize($old_mobile_target_url, ['string', 'trim']);
	}

	function setNewMobileTargetUrl($new_mobile_target_url) {
		$this->new_mobile_target_url = $this->sanitize($new_mobile_target_url, ['string', 'trim']);
	}

	function validation() {
		$validator = new Validation;
		$validator->add(['name', 'title', 'admin_target_url', 'merchant_target_url', 'old_mobile_target_url', 'new_mobile_target_url'], new PresenceOf([
			'message' => [
				'name'                  => 'nama harus diisi',
				'title'                 => 'teks harus diisi',
				'admin_target_url'      => 'link admin harus diisi',
				'merchant_target_url'   => 'link merchant harus diisi',
				'old_mobile_target_url' => 'link mobile lama harus diisi',
				'new_mobile_target_url' => 'link mobile baru harus diisi',
			],
		]));
		$validator->add('name', new Uniqueness([
			'message' => 'nama sudah ada',
		]));
		return $this->validate($validator);
	}
}