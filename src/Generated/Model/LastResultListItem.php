<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Slim last-execution result used on list responses (GET /checks) — {uid, status, timestamp,
 * durationMs} only. See LastResult for the full detail-response shape.
 */
final class LastResultListItem extends Model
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
