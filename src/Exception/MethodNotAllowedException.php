<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 405: the path exists but doesn't support this method.
 */
final class MethodNotAllowedException extends ApiException
{
    /**
     * The methods the path does support, from the `Allow` header.
     *
     * @return list<string>
     */
    public function allowedMethods(): array
    {
        $methods = [];
        foreach (explode(',', $this->response->getHeaderLine('Allow')) as $method) {
            $method = strtoupper(trim($method));
            if ($method !== '') {
                $methods[] = $method;
            }
        }

        return $methods;
    }
}
