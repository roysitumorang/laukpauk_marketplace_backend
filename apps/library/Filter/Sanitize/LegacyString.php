<?php

declare(strict_types=1);

namespace Application\Library\Filter\Sanitize;

use Stringable;

/**
 * The "string" sanitizer as it behaved in Phalcon 3.
 *
 * Phalcon 3 implemented "string" with FILTER_SANITIZE_STRING (deprecated in
 * PHP 8.1): it HTML-encodes single and double quotes and strips tags.
 * Phalcon 5 redefined "string" as htmlspecialchars(), which also encodes
 * &, < and >. Stored password hashes, names and other columns were produced
 * with the old behaviour, so the application registers this sanitizer under
 * the "string" name to keep login and lookups working unchanged.
 */
final readonly class LegacyString {
	function __invoke(mixed $input): string {
		if (!is_scalar($input) && !$input instanceof Stringable) {
			return '';
		}
		return (string) $input
			|> (static fn(string $value): string => str_replace(["'", '"'], ['&#39;', '&#34;'], $value))
			// FILTER_SANITIZE_STRING treats "< tag" as a tag too; strip_tags() does not.
			|> (static fn(string $value): string => preg_replace('/<\s+/', '<', $value))
			|> strip_tags(...);
	}
}
