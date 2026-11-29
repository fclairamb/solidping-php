<?php

declare(strict_types=1);

namespace SolidPing\Http;

/**
 * One HTTP exchange. Internal: it exists so the retry logic can be tested with a fake, it is not
 * a public extension point.
 *
 * @internal
 */
interface Transport
{
    /**
     * @param array<string, string> $headers
     *
     * @throws \SolidPing\Exception\TimeoutException when the request exceeds `$timeout` seconds
     * @throws \SolidPing\Exception\ConnectionException when the server cannot be reached
     */
    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): Response;
}
