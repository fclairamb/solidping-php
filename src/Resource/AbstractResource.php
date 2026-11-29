<?php

declare(strict_types=1);

namespace SolidPing\Resource;

use SolidPing\Client;
use SolidPing\Exception\SolidPingException;
use SolidPing\Model;
use SolidPing\Pagination\Paginator;

/** @internal Shared plumbing of the resources. */
abstract class AbstractResource
{
    public function __construct(protected readonly Client $client) {}

    /**
     * @template T of Model
     *
     * @param class-string<T> $class
     * @param array<string, mixed> $params
     *
     * @return \Generator<int, T>
     */
    protected function iterate(string $operation, string $class, array $params): \Generator
    {
        return Paginator::iterate($this->client, $operation, $class, $params);
    }

    /**
     * @template T of Model
     *
     * @param class-string<T> $class
     * @param array<string, string> $path
     * @param array<mixed>|null $body
     *
     * @return T
     */
    protected function call(string $operation, string $class, array $path = [], ?array $body = null): Model
    {
        $data = $this->client->operation($operation, $path, [], $body);
        if (!\is_array($data)) {
            throw new SolidPingException('unexpected empty response for ' . $operation);
        }

        return $class::fromArray($data);
    }

    /**
     * @param array<string, string> $path
     * @param array<mixed>|null $body
     */
    protected function callVoid(string $operation, array $path = [], ?array $body = null): void
    {
        $this->client->operation($operation, $path, [], $body);
    }
}
