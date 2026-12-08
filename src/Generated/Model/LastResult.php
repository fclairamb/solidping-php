<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Full last-execution result. Present only on the check DETAIL response (GET/POST/PUT/PATCH by
 * uid/slug) — the detail page renders output, metrics, and the SSL-chain card from these fields.
 * List responses (GET /checks) use the slimmer LastResultListItem instead, which omits
 * output/metrics: no list consumer (checks table, org dashboard, status dashboard) reads them, and
 * they can be large (SSL cert chains, DNSBL details).
 */
final class LastResult extends Model
{
    public const string STATUS_ABANDONED = 'abandoned';
    public const string STATUS_CREATED = 'created';
    public const string STATUS_DEGRADED = 'degraded';
    public const string STATUS_DOWN = 'down';
    public const string STATUS_ERROR = 'error';
    public const string STATUS_TIMEOUT = 'timeout';
    public const string STATUS_UNKNOWN = 'unknown';
    public const string STATUS_UP = 'up';
    public const string STATUS_WARNING = 'warning';

    /**
     * Response time in milliseconds
     *
     * @var int|float|null
     */
    public int|float|null $durationMs = null;

    /**
     * Performance metrics. HTTP checks record the phase timings in milliseconds, each present only
     * when that phase ran: dns_time_ms, connect_time_ms, tls_time_ms, ttfb_time_ms, download_time_ms
     * (only when the body was read) and redirect_time_ms (only after a redirect). Phases describe the
     * final hop of a redirect chain. Checks with `reuseConnections` also record connection_reused (1
     * when the probe rode a connection an earlier probe opened, so connect_time_ms and tls_time_ms are
     * absent, 0 otherwise).
     *
     * @var array<mixed>|null
     */
    public ?array $metrics = null;

    /**
     * Diagnostic output and error messages
     *
     * @var array<mixed>|null
     */
    public ?array $output = null;

    /**
     * Result status, mirroring every value `resultStatusString` can return: `up` and `warning` both
     * count as available (`warning` is "up, but something to report"), `degraded` only appears on
     * aggregated rollup rows, `down`/`timeout`/`error` are genuine failures, `created` is an attempt
     * that has not been executed yet, and `unknown` covers a missing or unrecognised raw status.
     * `abandoned` is server-minted by the abandoned-result reaper when nothing was ever reported for
     * an attempt (a worker crashed, restarted, or lost its lease). It is terminal but is excluded from
     * every availability calculation, so it must be rendered as a neutral "not counted" state, never
     * as a failure. Known values: up, warning, degraded, down, timeout, error, created, abandoned,
     * unknown.
     *
     * @var string|null
     */
    public ?string $status = null;

    /**
     * When the check was executed
     *
     * @var string|null
     */
    public ?string $timestamp = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['durationMs'] ?? null;
        if (\is_int($v) || \is_float($v)) {
            $m->durationMs = $v;
            unset($extra['durationMs']);
        }

        $v = $data['metrics'] ?? null;
        if (\is_array($v)) {
            $m->metrics = $v;
            unset($extra['metrics']);
        }

        $v = $data['output'] ?? null;
        if (\is_array($v)) {
            $m->output = $v;
            unset($extra['output']);
        }

        $v = $data['status'] ?? null;
        if (\is_string($v)) {
            $m->status = $v;
            unset($extra['status']);
        }

        $v = $data['timestamp'] ?? null;
        if (\is_string($v)) {
            $m->timestamp = $v;
            unset($extra['timestamp']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->durationMs !== null) {
            $out['durationMs'] = $this->durationMs;
        }
        if ($this->metrics !== null) {
            $out['metrics'] = $this->metrics;
        }
        if ($this->output !== null) {
            $out['output'] = $this->output;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status;
        }
        if ($this->timestamp !== null) {
            $out['timestamp'] = $this->timestamp;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
