<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use SolidPing\Client;
use SolidPing\Http\Response;
use SolidPing\Http\Transport;

/** Answers from a queue and records the requests: the retry logic needs no server for this. */
final class FakeTransport implements Transport
{
    /** @var list<array{method: string, url: string, headers: array<string, string>, body: ?string, timeout: float}> */
    public array $requests = [];

    /** @var list<float> */
    public array $sleeps = [];

    /** @param list<Response|\Throwable> $queue */
    public function __construct(private array $queue = []) {}

    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): Response
    {
        $this->requests[] = ['method' => $method, 'url' => $url, 'headers' => $headers, 'body' => $body, 'timeout' => $timeout];
        $next = array_shift($this->queue) ?? new Response(200, [], '{}');
        if ($next instanceof \Throwable) {
            throw $next;
        }

        return $next;
    }

    /** @param array<mixed> $extra */
    public function client(array $extra = []): Client
    {
        return new Client($extra + [
            'url' => 'http://sp.test',
            'org' => 'acme',
            'token' => 'secret-token',
            'transport' => $this,
            'sleeper' => function (float $seconds): void {
                $this->sleeps[] = $seconds;
            },
        ]);
    }

    /** @param array<mixed> $body */
    public static function json(int $status, array $body, array $headers = []): Response
    {
        return new Response($status, $headers, json_encode($body, JSON_THROW_ON_ERROR));
    }
}
