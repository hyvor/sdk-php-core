<?php

declare(strict_types=1);

namespace Hyvor\Sdk\Http;

/**
 * Builds a request path's query string (ex: `?limit=10&tags[]=a&tags[]=b`)
 * from an endpoint's query parameters, skipping nulls.
 *
 * @internal
 */
final class QueryString
{
    /**
     * @param array<string, mixed> $query
     */
    public static function build(array $query): string
    {
        $pairs = [];

        foreach ($query as $name => $value) {
            if ($value === null) {
                continue;
            }

            if (is_array($value)) {
                foreach ($value as $item) {
                    $pairs[] = rawurlencode($name . '[]') . '=' . rawurlencode(self::scalar($item));
                }
                continue;
            }

            $pairs[] = rawurlencode($name) . '=' . rawurlencode(self::scalar($value));
        }

        return $pairs === [] ? '' : '?' . implode('&', $pairs);
    }

    private static function scalar(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        throw new \InvalidArgumentException('Query parameter values must be scalars or lists of scalars.');
    }
}
