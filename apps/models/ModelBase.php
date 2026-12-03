<?php

namespace Application\Models;

use Phalcon\Mvc\Model;

/**
 * Phalcon hydrates every table column onto the model and the application attaches
 * ad-hoc attributes (rank, thumbnail, ...); PHP 8.2+ requires opting in to that.
 */
#[\AllowDynamicProperties]
class ModelBase extends Model {
	protected $_upload_config;

	/**
	 * Applies Phalcon 5 sanitizers to setter input. A missing value (null) is
	 * sanitized as an empty string, as the setters always stored it.
	 */
	protected function sanitize(mixed $value, string|array $sanitizers): mixed {
		return $this->getDI()->getShared('filter')->sanitize($value ?? '', $sanitizers);
	}

	function initialize() {
		if (property_exists($this, 'updated_by') && property_exists($this, 'updated_at')) {
			$this->skipAttributesOnCreate([
				'updated_by',
				'updated_at',
			]);
		}
		if (property_exists($this, 'created_by') && property_exists($this, 'created_at')) {
			$this->skipAttributesOnUpdate([
				'created_by',
				'created_at',
			]);
		}
	}

	function beforeValidationOnCreate() {
		if (property_exists($this, 'created_by') && property_exists($this, 'created_at')) {
			$session          = $this->getDI()->getSession();
			$this->created_by = $this->created_by ?: ($session && $session->has('user_id') ? $session->get('user_id') : null);
			$this->created_at = $this->getDI()->getCurrentDatetime()->format('Y-m-d H:i:s.u');
		}
	}

	function beforeValidationOnUpdate() {
		if (property_exists($this, 'updated_by') && property_exists($this, 'updated_at')) {
			$session          = $this->getDI()->getSession();
			$this->updated_by = $this->updated_by ?: ($session && $session->has('user_id') ? $session->get('user_id') : null);
			$this->updated_at = $this->getDI()->getCurrentDatetime()->format('Y-m-d H:i:s.u');
		}
	}
}