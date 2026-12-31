<?php
declare(strict_types=1);

namespace LanguageDictionary\Http;

use Cake\Http\ServerRequest;

/**
 * Reads the requested response mode from the `response_mode` query parameter and the
 * `X-Sten-Response-Mode` header.
 *
 * Absent selectors mean plain. Matching selectors choose their mode. Selectors that
 * disagree, or any unsupported value, resolve to null so the caller can reject the request.
 */
class ResponseModeResolver
{
    public const FRAGMENT = 'fragment';
    public const PLAIN = 'plain';
    public const HEADER = 'X-Sten-Response-Mode';
    public const QUERY = 'response_mode';

    private const ALIASES = [
        'fragment' => self::FRAGMENT,
        'fragment-json' => self::FRAGMENT,
        'plain' => self::PLAIN,
    ];

    /**
     * Returns `fragment`, `plain`, or null when the selectors are unsupported or conflicting.
     */
    public static function resolve(ServerRequest $request): ?string
    {
        $query = $request->getQuery(self::QUERY);
        if ($query !== null && !is_string($query)) {
            return null;
        }

        $modes = [];
        foreach ([$query, $request->getHeaderLine(self::HEADER)] as $selector) {
            $value = strtolower(trim((string)$selector));
            if ($value === '') {
                continue;
            }
            if (!isset(self::ALIASES[$value])) {
                return null;
            }
            $modes[] = self::ALIASES[$value];
        }

        $modes = array_values(array_unique($modes));
        if (count($modes) > 1) {
            return null;
        }

        return $modes[0] ?? self::PLAIN;
    }

    /**
     * True only when the request resolves to fragment mode. Invalid selectors count as plain.
     */
    public static function isFragment(ServerRequest $request): bool
    {
        return self::resolve($request) === self::FRAGMENT;
    }
}
