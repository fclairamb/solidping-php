<?php

declare(strict_types=1);

namespace SolidPing\Http;

/** @internal */
final readonly class Response
{
    /**
     * @param array<string, string> $headers header names in lower case
     */
    public function __construct(
        public int $status,
        public array $headers = [],
        public string $body = '',
    ) {}
}
