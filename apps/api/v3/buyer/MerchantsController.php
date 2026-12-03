<?php

namespace Application\Api\V3\Buyer;

use Application\Models\Post;
use Phalcon\Db\Enum as Db;

class MerchantsController extends ControllerBase {
	#[\Override]
	function beforeExecuteRoute() {
		if (!in_array($this->dispatcher->getActionName(), ['about', 'termsConditions'])) {
			parent::beforeExecuteRoute();
		}
	}

	function indexAction() {
		$currentPage = $this->dispatcher->getParam('page', 'int', 1);
		$searchQuery = $this->dispatcher->getParam('keyword', 'string') ?: null;
		$limit       = 10;
		$merchants   = [];
		$params      = [];
		$today       = lcfirst($this->currentDatetime->format('l'));
		$tomorrow    = lcfirst($this->currentDatetime->modify('+1 day')->format('l'));
		$stopWords   = preg_split('/,/', $this->db->fetchColumn("SELECT value FROM settings WHERE name = 'stop_words'"), -1, PREG_SPLIT_NO_EMPTY);
		$keywords    = '';
		if ($searchQuery) {
			$words = array_values(array_diff(preg_split('/ /', strtolower($searchQuery), -1, PREG_SPLIT_NO_EMPTY), $stopWords));
			foreach ($words as $i => $word) {
				$keywords .= ($i > 0 ? ' & ' : '') . $word . ':*';
			}
		}
		$query = <<<QUERY
			SELECT
				COUNT(DISTINCT a.id)
			FROM
				users a
				JOIN roles b ON a.role_id = b.id
				JOIN coverage_area c ON a.id = c.user_id
				JOIN user_product d ON a.id = d.user_id
				JOIN products e ON d.product_id = e.id
			WHERE
				a.status = 1 AND
				b.name = 'Merchant' AND
				c.village_id = {$this->_currentUser->village->id}
QUERY;
		if ($searchQuery && $keywords) {
			$query .= ' AND (';
			foreach (['e.keywords', 'a.keywords'] as $i => $field) {
				$query .= ($i ? ' OR ' : '') . "{$field} @@ TO_TSQUERY('{$keywords}')";
			}
			$query .= ')';
		}
		$totalMerchants = $this->db->fetchColumn($query, $params);
		$totalPages     = ceil($totalMerchants / $limit);
		$offset         = ($currentPage - 1) * $limit;
		$result         = $this->db->query(strtr($query, ['COUNT(DISTINCT a.id)' => <<<QUERY
			a.id,
			a.company,
			a.address,
			a.open_on_{$today} AS "openToday",
			a.open_on_{$tomorrow} AS "openTomorrow",
			a.business_opening_hour AS "businessOpeningHour",
			a.business_closing_hour AS "businessClosingHour",
			a.delivery_hours AS "deliveryHours",
			a.minimum_purchase AS "minimumPurchase",
			AVG(c.shipping_cost) AS "shippingCost",
			a.merchant_note AS "merchantNote",
			SUM(TS_RANK(e.keywords, TO_TSQUERY('{$keywords}')) + TS_RANK(e.keywords, TO_TSQUERY('{$keywords}'))) AS relevancy
QUERY
			]) . " GROUP BY a.id ORDER BY a.company LIMIT {$limit} OFFSET {$offset}", $params);
		$result->setFetchMode(Db::FETCH_OBJ);
		while ($item = $result->fetch()) {
			unset($item->relevancy);
			$availability = 'Hari ini ';
			if ($item->openToday && $item->businessClosingHour > $this->currentDatetime->format('G')) {
				$availability .= 'buka';
			} else {
				$availability .= 'tutup';
			}
			$availability .= ', besok ';
			if ($item->openTomorrow) {
				$availability .= 'buka';
			} else {
				$availability .= 'tutup';
			}
			$businessHours = range($item->businessOpeningHour, $item->businessClosingHour);
			$hours         = explode(',', (string) $item->deliveryHours);
			if ($hours) {
				foreach ($businessHours as &$hour) {
					if (!in_array($hour, $hours)) {
						$hour = ',';
					} else {
						$hour .= '.00';
					}
				}
			}
			$deliveryHours = trim(preg_replace(['/\,+/', '/(0)([1-9])/', '/([1-2]?[0-9]\.00)(-[1-2]?[0-9]\.00)+(-[1-2]?[0-9]\.00)/'], [',', '\1-\2', '\1\3'], implode('', $businessHours)), ',');
			$merchants[]   = [
				'id'               => $item->id,
				'company'          => $item->company,
				'address'          => $item->address,
				'availability'     => $availability,
				'delivery_hours'   => $deliveryHours ? $deliveryHours . ' WIB' : '-',
				'minimum_purchase' => $item->minimumPurchase,
				'shipping_cost'    => $item->shippingCost,
				'merchant_note'    => $item->merchantNote,
			];
		}
		if (!$merchants) {
			if ($searchQuery) {
				$this->_response['message'] = 'Penjual tidak ditemukan.';
			} else if (!$totalPages) {
				$this->_response['message'] = 'Maaf, daerah Anda di luar wilayah operasional Kami.';
			}
		} else {
			$this->_response['status']            = 1;
			$this->_response['data']['merchants'] = $merchants;
		}
		$this->response->setJsonContent($this->_response, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES);
		return $this->response;
	}

	function aboutAction() {
		$this->_response = [
			'status' => 1,
			'data'   => ['company_profile' => Post::findFirstBySubject('Tentang Kami')->body],
		];
		$this->response->setJsonContent($this->_response, JSON_UNESCAPED_SLASHES);
		return $this->response;
	}

	function termsConditionsAction() {
		$this->_response = [
			'status' => 1,
			'data'   => ['terms_conditions' => Post::findFirstBySubject('Kebijakan dan Privasi')->body],
		];
		$this->response->setJsonContent($this->_response, JSON_UNESCAPED_SLASHES);
		return $this->response;
	}
}