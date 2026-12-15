<?php

declare(strict_types=1);

namespace SolidPing;

use SolidPing\Exception\ApiException;
use SolidPing\Exception\AuthenticationException;
use SolidPing\Exception\ConflictException;
use SolidPing\Exception\ConnectionException;
use SolidPing\Exception\NotFoundException;
use SolidPing\Exception\PermissionDeniedException;
use SolidPing\Exception\RateLimitException;
use SolidPing\Exception\SolidPingException;
use SolidPing\Exception\TimeoutException;
use SolidPing\Exception\ValidationException;
use SolidPing\Generated\Operations;
use SolidPing\Http\CurlTransport;
use SolidPing\Http\Response;
use SolidPing\Http\Transport;
use SolidPing\Resource\Channels;
use SolidPing\Resource\Checks;
use SolidPing\Resource\Incidents;
use SolidPing\Resource\MaintenanceWindows;
use SolidPing\Resource\StatusPages;

/**
 * The SolidPing client: URL, organization and personal access token are given once, here or
 * through `SOLIDPING_URL`, `SOLIDPING_ORG` and `SOLIDPING_TOKEN`.
 *
 * Options: `url` (default `https://solidping.io`), `org`, `token`, `timeout` (seconds, default
 * 30), `max_retries` (default 2), `logger` (a callable taking the line, or an object with a
 * `debug(string $message)` method; without it, `SOLIDPING_LOG=debug` logs to the PHP error log).
 * `transport` and `sleeper` are internal, for the tests of the SDK.
 *
 * @phpstan-type Options array{url?: string, org?: string, token?: string, timeout?: float|int, max_retries?: int, logger?: callable(string): void|object, transport?: Transport, sleeper?: callable(float): void}
 */
final class Client
{
    public const string VERSION = '0.12.0'; // x-release-please-version

    private const string DEFAULT_URL = 'https://solidping.io';
    private const float BACKOFF_BASE = 0.5;
    private const float BACKOFF_CAP = 8.0;
    private const float RETRY_AFTER_CAP = 60.0;

    public readonly Checks $checks;
    public readonly Incidents $incidents;
    public readonly StatusPages $statusPages;
    public readonly MaintenanceWindows $maintenanceWindows;
    public readonly Channels $channels;

    private readonly string $url;
    private readonly string $org;
    private readonly string $token;
    private readonly float $timeout;
    private readonly int $maxRetries;
    private readonly Transport $transport;
    private readonly bool $debug;
    private readonly mixed $logger;

    /** @var callable(float): void */
    private $sleeper;

    /**
     * @param Options $options
     *
     * @throws \InvalidArgumentException when the organization or the token is missing
     */
    public function __construct(array $options = [])
    {
        $org = self::option($options['org'] ?? null, 'SOLIDPING_ORG');
        $token = self::option($options['token'] ?? null, 'SOLIDPING_TOKEN');
        if ($org === null) {
            throw new \InvalidArgumentException('SolidPing: the organization is missing (option "org" or SOLIDPING_ORG)');
        }
        if ($token === null) {
            throw new \InvalidArgumentException('SolidPing: the token is missing (option "token" or SOLIDPING_TOKEN)');
        }

        $this->url = rtrim(self::option($options['url'] ?? null, 'SOLIDPING_URL') ?? self::DEFAULT_URL, '/');
        $this->org = $org;
        $this->token = $token;
        $this->timeout = (float) ($options['timeout'] ?? 30);
        $this->maxRetries = max(0, $options['max_retries'] ?? 2);
        $this->transport = $options['transport'] ?? new CurlTransport();
        $this->sleeper = $options['sleeper'] ?? static function (float $seconds): void {
            usleep((int) round($seconds * 1_000_000));
        };
        $this->logger = $options['logger'] ?? null;
        $this->debug = strtolower((string) getenv('SOLIDPING_LOG')) === 'debug';

        $this->checks = new Checks($this);
        $this->incidents = new Incidents($this);
        $this->statusPages = new StatusPages($this);
        $this->maintenanceWindows = new MaintenanceWindows($this);
        $this->channels = new Channels($this);
    }

    /**
     * Calls any endpoint with the same authentication, retries and errors as the resources.
     * `{org}` in the path is replaced by the organization. Returns the decoded JSON (`null` for
     * an empty answer).
     *
     * @param array<mixed>|null $body JSON request body
     * @param array<string, mixed> $query
     *
     * @throws SolidPingException
     */
    public function request(string $method, string $path, ?array $body = null, array $query = []): mixed
    {
        $method = strtoupper($method);
        $path = str_replace('{org}', rawurlencode($this->org), $path);
        $target = $path . self::queryString($query);
        $payload = $body === null ? null : json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $headers = [
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
            'User-Agent' => 'solidping-php/' . self::VERSION,
        ];
        if ($payload !== null) {
            $headers['Content-Type'] = 'application/json';
        }

        for ($attempt = 0;; ++$attempt) {
            $started = hrtime(true);
            $delay = null;
            try {
                $response = $this->transport->send($method, $this->url . $target, $headers, $payload, $this->timeout);
            } catch (ConnectionException $e) {
                $this->log($method, $target, $e instanceof TimeoutException ? 'timeout' : 'connection error', $started, $attempt);
                if ($method === 'POST' || $attempt >= $this->maxRetries) {
                    throw $e;
                }
                ($this->sleeper)(self::backoff($attempt));
                continue;
            }
            $this->log($method, $target, (string) $response->status, $started, $attempt);

            if ($response->status < 300) {
                return self::decode($response);
            }

            $retryable = $response->status === 429 || ($response->status >= 500 && $method !== 'POST');
            if ($retryable && $attempt < $this->maxRetries) {
                $delay = $response->status === 429 ? self::retryAfter($response) : null;
                ($this->sleeper)($delay ?? self::backoff($attempt));
                continue;
            }

            throw self::error($response);
        }
    }

    /**
     * Calls an operation of the generated table.
     *
     * @param array<string, string> $pathParams
     * @param array<string, mixed> $query
     * @param array<mixed>|null $body
     *
     * @internal used by the resources
     */
    public function operation(string $id, array $pathParams = [], array $query = [], ?array $body = null): mixed
    {
        $op = Operations::TABLE[$id] ?? throw new \LogicException('unknown operation ' . $id);
        $path = $op['path'];
        foreach ($op['pathParams'] as $name) {
            $path = str_replace('{' . $name . '}', rawurlencode($pathParams[$name] ?? ''), $path);
        }

        return $this->request($op['method'], $path, $body, $query);
    }

    /** @internal used by the paginator */
    public function isPaginated(string $operation): bool
    {
        return (Operations::TABLE[$operation] ?? throw new \LogicException('unknown operation ' . $operation))['paginated'];
    }

    private static function option(mixed $value, string $env): ?string
    {
        if (\is_string($value) && $value !== '') {
            return $value;
        }
        $fromEnv = getenv($env);

        return \is_string($fromEnv) && $fromEnv !== '' ? $fromEnv : null;
    }

    /** @param array<string, mixed> $query */
    private static function queryString(array $query): string
    {
        $pairs = [];
        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }
            $text = match (true) {
                \is_bool($value) => $value ? 'true' : 'false',
                \is_scalar($value) => (string) $value,
                default => null,
            };
            if ($text !== null) {
                $pairs[] = rawurlencode($key) . '=' . rawurlencode($text);
            }
        }

        return $pairs === [] ? '' : '?' . implode('&', $pairs);
    }

    private static function backoff(int $attempt): float
    {
        $base = min(self::BACKOFF_CAP, self::BACKOFF_BASE * (2 ** $attempt));

        return $base * (0.5 + random_int(0, 1000) / 2000);
    }

    private static function retryAfter(Response $response): ?float
    {
        $header = $response->headers['retry-after'] ?? null;
        if ($header === null || !is_numeric($header)) {
            return null;
        }

        return min(self::RETRY_AFTER_CAP, max(0.0, (float) $header));
    }

    private static function decode(Response $response): mixed
    {
        if (trim($response->body) === '') {
            return null;
        }
        try {
            return json_decode($response->body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new SolidPingException('invalid JSON in the response: ' . $e->getMessage(), 0, $e);
        }
    }

    private static function error(Response $response): ApiException
    {
        $data = [];
        try {
            $decoded = json_decode($response->body, true, 512, JSON_THROW_ON_ERROR);
            if (\is_array($decoded)) {
                $data = $decoded;
            }
        } catch (\JsonException) {
            // not an API error body: the status alone tells
        }
        $code = \is_string($data['code'] ?? null) ? $data['code'] : null;
        $title = \is_string($data['title'] ?? null) ? $data['title'] : 'HTTP ' . $response->status;
        $detail = \is_string($data['detail'] ?? null) ? $data['detail'] : null;
        $fields = [];
        if (\is_array($data['fields'] ?? null)) {
            foreach ($data['fields'] as $field) {
                if (\is_array($field)) {
                    $fields[] = $field;
                }
            }
        }

        return match ($response->status) {
            404 => new NotFoundException($response->status, $code, $title, $detail, $fields),
            401 => new AuthenticationException($response->status, $code, $title, $detail, $fields),
            403 => new PermissionDeniedException($response->status, $code, $title, $detail, $fields),
            400, 422 => new ValidationException($response->status, $code, $title, $detail, $fields),
            409 => new ConflictException($response->status, $code, $title, $detail, $fields),
            429 => new RateLimitException($response->status, $code, $title, $detail, $fields, self::retryAfter($response)),
            default => new ApiException($response->status, $code, $title, $detail, $fields),
        };
    }

    /** One line per attempt. The token and the Authorization header never reach it. */
    private function log(string $method, string $target, string $outcome, int|float $started, int $attempt): void
    {
        if ($this->logger === null && !$this->debug) {
            return;
        }
        $line = \sprintf(
            'solidping: %s %s -> %s (%d ms, attempt %d)',
            $method,
            $target,
            $outcome,
            (int) round((hrtime(true) - $started) / 1_000_000),
            $attempt + 1,
        );
        if (\is_callable($this->logger)) {
            ($this->logger)($line);
        } elseif (\is_object($this->logger) && method_exists($this->logger, 'debug')) {
            $this->logger->debug($line);
        } else {
            error_log($line);
        }
    }
}
