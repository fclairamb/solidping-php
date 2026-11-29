<?php

declare(strict_types=1);

namespace SolidPing\Exception;

/** HTTP 429, once the retries are used up. */
class RateLimitException extends ApiException
{
    /**
     * @param list<array<mixed>> $fields
     * @param float|null $retryAfter seconds asked by the `Retry-After` header
     */
    public function __construct(
        int $status,
        ?string $errorCode = null,
        string $title = '',
        ?string $detail = null,
        array $fields = [],
        public readonly ?float $retryAfter = null,
    ) {
        parent::__construct($status, $errorCode, $title, $detail, $fields);
    }
}
