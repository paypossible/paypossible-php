<?php

declare(strict_types=1);

namespace PayPossible\Http;

use InvalidArgumentException;

/**
 * Fills `{placeholder}` segments of an API path template.
 */
final class Path
{
    /**
     * Replaces each `{name}` in the template with its URL-encoded value.
     *
     * Values are encoded with rawurlencode(), so an email address such as
     * `a+b@example.com` becomes `a%2Bb%40example.com` and a `/` can't change
     * the path.
     *
     * @param array<string, int|string> $params
     *
     * @throws InvalidArgumentException when a placeholder has no value, a value
     *                                  is empty, or a value has no placeholder
     */
    public static function expand(string $template, array $params = []): string
    {
        $used = [];

        $path = preg_replace_callback(
            '/\{([A-Za-z_][A-Za-z0-9_]*)\}/',
            static function (array $match) use ($params, &$used, $template): string {
                $name = $match[1];
                if (!array_key_exists($name, $params)) {
                    throw new InvalidArgumentException(sprintf(
                        'Missing value for "{%s}" in path "%s".',
                        $name,
                        $template,
                    ));
                }

                $value = (string) $params[$name];
                if ($value === '') {
                    throw new InvalidArgumentException(sprintf(
                        'Empty value for "{%s}" in path "%s".',
                        $name,
                        $template,
                    ));
                }

                $used[$name] = true;

                return rawurlencode($value);
            },
            $template,
        );

        $unused = array_diff(array_keys($params), array_keys($used));
        if ($unused !== []) {
            throw new InvalidArgumentException(sprintf(
                'Path "%s" has no placeholder for: %s.',
                $template,
                implode(', ', $unused),
            ));
        }

        return (string) $path;
    }
}
