<?php

declare(strict_types=1);

namespace Application\Library\Http;

use JsonSerializable;
use Override;
use Phalcon\Http\Response;
use Phalcon\Http\ResponseInterface;
use stdClass;

/**
 * JSON response for the mobile API.
 *
 * The PHP code names attributes in camelCase, but the apps read snake_case
 * keys, so camelCase keys are converted on the way out (finalBill ->
 * final_bill). Keys that are not camelCase identifiers (ids, dates, labels)
 * are left alone.
 */
class SnakeCaseJsonResponse extends Response {
	#[Override]
	function setJsonContent($content, int $jsonOptions = 0, int $depth = 512): ResponseInterface {
		return parent::setJsonContent(self::snakeCaseKeys($content), $jsonOptions, $depth);
	}

	static function snakeCaseKeys(mixed $value): mixed {
		if ($value instanceof JsonSerializable) {
			$value = $value->jsonSerialize();
		}
		if (is_array($value)) {
			$converted = [];
			foreach ($value as $key => $item) {
				$converted[self::snakeCase($key)] = self::snakeCaseKeys($item);
			}
			return $converted;
		}
		if ($value instanceof stdClass) {
			$converted = new stdClass();
			foreach (get_object_vars($value) as $key => $item) {
				$converted->{self::snakeCase($key)} = self::snakeCaseKeys($item);
			}
			return $converted;
		}
		return $value;
	}

	private static function snakeCase(int|string $key): int|string {
		return is_string($key) && preg_match('/^[a-z][a-z0-9]*(?:[A-Z][a-z0-9]*)+$/', $key)
			? strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $key))
			: $key;
	}
}
