<?php

declare(strict_types=1);

namespace Application\Library\Utils;

use RuntimeException;
use Transliterator;

/**
 * Slug generator.
 *
 * Port of the Phalcon 3 incubator Phalcon\Utils\Slug that this application
 * used, which is not part of Phalcon 5.
 */
final class Slug {
	#[\NoDiscard]
	static function generate(string $string, array $replace = [], string $delimiter = '-'): string {
		if (!extension_loaded('intl')) {
			throw new RuntimeException('intl module not loaded');
		}
		$old_locale = setlocale(LC_ALL, '0');
		setlocale(LC_ALL, 'en_US.UTF-8');
		try {
			return str_replace(array_keys($replace), array_values($replace), $string)
				|> htmlspecialchars_decode(...)
				|> (static fn(string $s): string => mb_convert_encoding($s, 'UTF-8', 'auto'))
				|> Transliterator::create('Any-Latin; Latin-ASCII')->transliterate(...)
				|> (static fn(string $s): string => preg_replace('#[^\pL\d]+#u', '-', $s))
				|> (static fn(string $s): string => trim($s, '-'))
				|> (static fn(string $s): string => preg_replace('~[^-\w]+~', '', $s))
				|> strtolower(...)
				|> (static fn(string $s): string => preg_replace('#[\/_|+ -]+#', $delimiter, $s))
				|> (static fn(string $s): string => trim($s, $delimiter));
		} finally {
			if ($old_locale !== false) {
				setlocale(LC_ALL, $old_locale);
			}
		}
	}
}
