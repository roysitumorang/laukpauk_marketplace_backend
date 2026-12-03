<?php

declare(strict_types=1);

namespace Application\Library\Auth;

use DateTimeInterface;
use Exception;

/**
 * Minimal HS256 JSON Web Token encoder/decoder used by the mobile API.
 *
 * Formerly an anonymous class inside apps/config/services.php; the token
 * format and the error messages (the API maps "Expired token") are unchanged.
 */
final readonly class JsonWebToken {
	private const int LIFETIME = 1209600; // 14 days

	function __construct(
		private int $timestamp,
		#[\SensitiveParameter] private string $secretKey,
	) {}

	#[\NoDiscard]
	function encode(array $data): string {
		$header_payload = implode('.', [
			self::base64UrlEncode('{"alg":"HS256","typ":"JWT"}'),
			self::base64UrlEncode(json_encode([
				'iat'  => $this->timestamp,
				'nbf'  => $this->timestamp,
				'exp'  => $this->timestamp + self::LIFETIME,
				'data' => $data,
			], JSON_NUMERIC_CHECK)),
		]);
		return $header_payload . '.' . self::base64UrlEncode($this->sign($header_payload));
	}

	/**
	 * @throws Exception
	 */
	#[\NoDiscard]
	function decode(#[\SensitiveParameter] mixed $token): object {
		$segments = explode('.', (string) $token);
		if (count($segments) !== 3) {
			throw new Exception('Wrong number of segments');
		}
		[$encoded_header, $encoded_payload, $encoded_signature] = $segments;
		if (!($header = json_decode(self::base64UrlDecode($encoded_header)))) {
			throw new Exception('Invalid header encoding');
		}
		if (!($payload = json_decode(self::base64UrlDecode($encoded_payload)))) {
			throw new Exception('Invalid claims encoding');
		}
		if (!($signature = self::base64UrlDecode($encoded_signature))) {
			throw new Exception('Invalid signature encoding');
		}
		match (true) {
			empty($header->alg)                                                       => throw new Exception('Empty algorithm'),
			$header->alg != 'HS256'                                                   => throw new Exception('Invalid algorithm'),
			!hash_equals($signature, $this->sign("{$encoded_header}.{$encoded_payload}")) => throw new Exception('Signature verification failed'),
			isset($payload->nbf) && $payload->nbf > $this->timestamp                  => throw new Exception('Cannot handle token prior to ' . date(DateTimeInterface::ISO8601, (int) $payload->nbf)),
			isset($payload->iat) && $payload->iat > $this->timestamp                  => throw new Exception('Cannot handle token prior to ' . date(DateTimeInterface::ISO8601, (int) $payload->iat)),
			isset($payload->exp) && $this->timestamp >= $payload->exp                 => throw new Exception('Expired token'),
			!is_object($payload->data ?? null)                                        => throw new Exception('Invalid payload'),
			default                                                                   => null,
		};
		return $payload->data;
	}

	private function sign(string $message): string {
		return hash_hmac('sha256', $message, $this->secretKey, true);
	}

	private static function base64UrlDecode(string $input): string|false {
		return base64_decode(str_pad(strtr($input, '-_', '+/'), strlen($input) % 4, '=', STR_PAD_RIGHT));
	}

	private static function base64UrlEncode(string $input): string {
		return rtrim(strtr(base64_encode($input), '+/', '-_'), '=');
	}
}
