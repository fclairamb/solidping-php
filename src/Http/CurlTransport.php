<?php

declare(strict_types=1);

namespace SolidPing\Http;

use SolidPing\Exception\ConnectionException;
use SolidPing\Exception\TimeoutException;

/** @internal */
final class CurlTransport implements Transport
{
    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): Response
    {
        $handle = curl_init($url);
        if ($handle === false) {
            throw new ConnectionException('cannot initialise curl');
        }

        $lines = [];
        foreach ($headers as $name => $value) {
            $lines[] = $name . ': ' . $value;
        }
        $responseHeaders = [];
        /** @var array<int, mixed> $options */
        $options = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT_MS => (int) ceil($timeout * 1000),
            CURLOPT_TIMEOUT_MS => (int) ceil($timeout * 1000),
            CURLOPT_HEADERFUNCTION => static function (\CurlHandle $h, string $line) use (&$responseHeaders): int {
                $parts = explode(':', $line, 2);
                if (\count($parts) === 2) {
                    $responseHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }

                return \strlen($line);
            },
        ];
        if ($body !== null) {
            $options[CURLOPT_POSTFIELDS] = $body;
        }
        curl_setopt_array($handle, $options);

        $result = curl_exec($handle);
        if ($result === false || \is_bool($result)) {
            $message = curl_error($handle);
            $timedOut = curl_errno($handle) === CURLE_OPERATION_TIMEDOUT;
            throw $timedOut
                ? new TimeoutException('request timed out: ' . $message)
                : new ConnectionException('connection failed: ' . $message);
        }

        return new Response((int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE), $responseHeaders, $result);
    }
}
