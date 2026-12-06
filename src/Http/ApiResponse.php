<?php

declare(strict_types=1);

namespace PayPossible\Http;

use PayPossible\Exception\UnexpectedResponseException;
use Psr\Http\Message\ResponseInterface;

/**
 * A successful (2xx) API response with its decoded JSON body.
 */
final readonly class ApiResponse
{
    /**
     * @param mixed $data the decoded JSON body; null when the body was empty
     */
    public function __construct(
        public ResponseInterface $response,
        public mixed $data,
    ) {}

    public function statusCode(): int
    {
        return $this->response->getStatusCode();
    }

    public function header(string $name): ?string
    {
        return $this->response->hasHeader($name) ? $this->response->getHeaderLine($name) : null;
    }

    /**
     * The body as a JSON object.
     *
     * @return array<mixed>
     *
     * @throws UnexpectedResponseException when the body isn't a JSON object
     */
    public function object(): array
    {
        if (!is_array($this->data) || ($this->data !== [] && array_is_list($this->data))) {
            throw new UnexpectedResponseException(
                sprintf('Expected a JSON object in the %d response body.', $this->statusCode()),
                $this->response,
            );
        }

        return $this->data;
    }
}
