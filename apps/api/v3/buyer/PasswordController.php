<?php

namespace Application\Api\V3\Buyer;

use Application\Library\Auth\BuyerAccessToken;
use Application\Models\{Device, Role, User};

class PasswordController extends ControllerBase {
	#[\Override]
	function beforeExecuteRoute() {
		if ($this->dispatcher->getActionName() === 'save') {
			parent::beforeExecuteRoute();
		}
	}

	function saveAction() {
		$device_token = $this->_post->device_token ?? null;
		try {
			if (!$this->_post->old_password) {
				throw new \Exception('Password Lama harus diisi.');
			}
			if (!$this->_current_user->verifyPassword($this->_post->old_password ?? null)) {
				throw new \Exception('Password Lama salah.');
			}
			if (!$this->_post->new_password) {
				throw new \Exception('Password Baru harus diisi.');
			}
			$this->_current_user->setNewPassword($this->_post->new_password);
			$this->_current_user->setNewPasswordConfirmation($this->_post->new_password);
			if ($this->_current_user->validation() && $this->_current_user->update()) {
				if ($device_token) {
					if (strlen($device_token) === 36 && !$this->_current_user->device_token) {
						$device = Device::findFirstByToken($device_token);
						if (!$device) {
							$device             = new Device;
							$device->user_id    = $this->_current_user->id;
							$device->token      = $device_token;
							$device->created_by = $this->_current_user->id;
							$device->create();
						} else if ($device->user_id != $this->_current_user->id) {
							$device->user_id    = $this->_current_user->id;
							$device->updated_by = $this->_current_user->id;
							$device->update();
						}
					} else if ($device_token != $this->_current_user->device_token) {
						$old_owner = User::findFirst(['id != ?0 AND device_token = ?1', 'bind' => [$this->_current_user->id, $device_token]]);
						if ($old_owner) {
							$old_owner->assign(['device_token' => null])->update();
						}
						$this->_current_user->assign(['device_token' => $device_token])->update();
						$this->_current_user->getDevices()->delete();
					}
				}
				$this->_response['status'] = 1;
				throw new \Exception('Ganti password berhasil!');
			}
			throw new \Exception('Ganti password tidak berhasil!');
		} catch (\Exception $e) {
			$this->_response['message'] = $e->getMessage();
		}
		$this->response->setJsonContent($this->_response);
		return $this->response;
	}

	function sendResetTokenAction() {
		try {
			if (!$this->_post->mobile_phone || !($user = User::findFirst(['role_id = ?0 AND mobile_phone = ?1', 'bind' => [Role::BUYER, $this->_post->mobile_phone]]))) {
				throw new \Exception('No HP tidak terdaftar!');
			}
			if ($user->status == -1) {
				throw new \Exception('Akun Anda telah dinonaktifkan!');
			}
			$user->sendPasswordResetToken();
			$this->_response['status'] = 1;
			throw new \Exception('Token password telah dikirim via sms!');
		} catch (\Exception $e) {
			$this->_response['message'] = $e->getMessage();
		}
		$this->response->setJsonContent($this->_response);
		return $this->response;
	}

	function resetAction() {
		$device_token = $this->_post->device_token ?? null;
		try {
			if (!$this->_post->password_reset_token || !($user = User::findFirst(['status = 1 AND role_id = ?0 AND password_reset_token = ?1', 'bind' => [Role::BUYER, $this->_post->password_reset_token]]))) {
				throw new \Exception('Token reset password tidak valid!.');
			}
			if (!$this->_post->new_password) {
				throw new \Exception('Password baru harus diisi.');
			}
			if ($user->resetPassword($this->_post->new_password)) {
				if ($device_token) {
					if (strlen($device_token) === 36 && !$user->device_token) {
						$device = Device::findFirstByToken($device_token);
						if (!$device) {
							$device             = new Device;
							$device->user_id    = $user->id;
							$device->token      = $device_token;
							$device->created_by = $user->id;
							$device->create();
						} else if ($device->user_id != $user->id) {
							$device->user_id    = $user->id;
							$device->updated_by = $user->id;
							$device->update();
						}
					} else if ($device_token != $user->device_token) {
						$old_owner = User::findFirst(['id != ?0 AND device_token = ?1', 'bind' => [$this->_current_user->id, $device_token]]);
						if ($old_owner) {
							$old_owner->assign(['device_token' => null])->update();
						}
						$user->assign(['device_token' => $device_token])->update();
						$user->getDevices()->delete();
					}
				}
				$current_user = [
					'id'           => $user->id,
					'name'         => $user->name,
					'role'         => $user->role->name,
					'mobile_phone' => $user->mobile_phone,
					'address'      => $user->address,
					'subdistrict'  => [
						'id'   => $user->village->subdistrict->id,
						'name' => $user->village->subdistrict->name,
					],
					'village'      => [
						'id'   => $user->village->id,
						'name' => $user->village->name,
					],
					'city'         => [
						'id'   => $user->village->subdistrict->city->id,
						'name' => $user->village->subdistrict->city->name,
					],
					'province'     => [
						'id'   => $user->village->subdistrict->city->province->id,
						'name' => $user->village->subdistrict->city->province->name,
					],
				];
				$payload                                 = ['api_key' => $user->api_key];
				$this->_response['status']               = 1;
				$this->_response['data']['access_token'] = new BuyerAccessToken($this->config->encryption_key)->issue($payload);
				$this->_response['data']['current_user'] = $current_user;
				throw new \Exception('Reset password berhasil!');
			}
			throw new \Exception('Reset password tidak berhasil!');
		} catch (\Exception $e) {
			$this->_response['message'] = $e->getMessage();
		}
		$this->response->setJsonContent($this->_response);
		return $this->response;
	}
}