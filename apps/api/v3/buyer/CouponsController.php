<?php

namespace Application\Api\V3\Buyer;

use Application\Models\{Release, Role};
use Phalcon\Db\Enum as Db;

class CouponsController extends ControllerBase {
	function checkAction() {
		$code       = $this->_server->coupon_code ?? null;
		$appVersion = $this->request->getServer('HTTP_APP_VERSION');
		$total      = 0;
		$today      = $this->currentDatetime->format('Y-m-d');
		try {
			if (!$this->request->isOptions() || !$code) {
				throw new \Exception('Request tidak valid!');
			}
			$params = [<<<QUERY
				SELECT
					a.id,
					a.price_discount AS "priceDiscount",
					a.discount_type AS "discountType",
					a.multiple_use AS "multipleUse",
					a.minimum_purchase AS "minimumPurchase",
					d.version AS "minimumVersion",
					a.maximum_usage AS "maximumUsage",
					COUNT(DISTINCT b.id) AS "personalUsage",
					COUNT(DISTINCT c.id) AS "totalUsage"
				FROM
					coupons a
					LEFT JOIN orders b ON a.id = b.coupon_id AND b.status != '1' AND b.buyer_id = ?
					LEFT JOIN orders c ON a.id = c.coupon_id AND c.status != '1'
					LEFT JOIN releases d ON a.release_id = d.id
				WHERE
					a.status = '1' AND
					a.effective_date <= ? AND
					a.expiry_date > ? AND
					a.code = ?
				GROUP BY a.id, d.version
QUERY
				,
				$this->_currentUser->id,
				$today,
				$today,
				$code,
			];
			$coupon = $this->db->fetchOne(array_shift($params), Db::FETCH_OBJ, $params);
			if (!$coupon ||
				($coupon->maximumUsage && $coupon->totalUsage >= $coupon->maximumUsage) ||
				($coupon->minimumVersion && (!$appVersion || !Release::findFirst(['userType = ?0 AND version = ?1', 'bind' => ['buyer', $appVersion]]) || $appVersion < $coupon->minimumVersion)) ||
				(!$coupon->multipleUse && $coupon->personalUsage >= 1)) {
				throw new \Exception("Kode voucher {$code} tidak valid! Silahkan cek lagi atau kosongkan untuk melanjutkan pemesanan.");
			}
			foreach ($this->_server->orders ?? [] as $cart) {
				$params = [<<<QUERY
					SELECT
						a.id,
						a.company,
						b.shipping_cost AS "shippingCost",
						a.minimum_purchase AS "minimumPurchase"
					FROM
						users a
						JOIN coverage_area b ON a.id = b.user_id
					WHERE
						a.status = 1 AND
						a.role_id = ? AND
						a.id = ? AND
						b.village_id = ?
QUERY
					, Role::MERCHANT, $cart->merchant_id, $this->_currentUser->village->id];
				$merchant = $this->db->fetchOne(array_shift($params), Db::FETCH_OBJ, $params);
				if (!$merchant) {
					throw new \Exception("Kode voucher {$code} tidak valid! Silahkan cek lagi atau kosongkan untuk melanjutkan pemesanan.");
				}
				$purchase = 0;
				foreach ($cart->products as $item) {
					$product = $this->db->fetchOne('SELECT price, stock FROM user_product WHERE published = 1 AND price > 0 AND stock > 0 AND user_id = ? AND id = ?', Db::FETCH_OBJ, [$merchant->id, $item->id]);
					if (!$product) {
						throw new \Exception("Produk {$merchant->company} tidak valid! Silahkan cek pesanan Anda kembali atau hapus pesanan dari penjual tersebut untuk melanjutkan pemesanan!");
					}
					$purchase += min(max($item->quantity, 0), $product->stock) * $product->price;
				}
				foreach ($cart->sale_packages as $item) {
					$salePackage = $this->db->fetchOne("SELECT id, name, price, stock FROM sale_packages WHERE published = '1' AND price > 0 AND stock > 0 AND user_id = ? AND id = ?", Db::FETCH_OBJ, [$merchant->id, $item->id]);
					if (!$salePackage) {
						throw new \Exception('Order Anda tidak valid');
					}
					$purchase += min(max($item->quantity, 0), $salePackage->stock) * $salePackage->price;
				}
				if ($purchase < $merchant->minimumPurchase) {
					throw new \Exception("Order di {$merchant->company} minimal Rp. " . number_format($merchant->minimumPurchase) . " untuk dapat diproses!");
				}
				$total += $purchase;
			}
			if ($coupon->minimumPurchase && $total < $coupon->minimumPurchase) {
				throw new \Exception("Kode voucher {$code} berlaku untuk belanja minimal Rp. " . number_format($coupon->minimumPurchase));
			}
			$this->_response['status']           = 1;
			$this->_response['data']['discount'] = $coupon->discountType == 1 ? $coupon->priceDiscount : ceil($coupon->priceDiscount * $total / 100.0);
		} catch (\Exception $e) {
			$this->_response['message'] = $e->getMessage();
		}
		$this->response->setJsonContent($this->_response, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES);
		return $this->response;
	}
}