<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Delivery state, present while the stream is enabled.
 */
final class AuditStreamStatus extends Model
{
    public const string PAUSED_REASON_INTEGRATION_DISABLED = 'integration_disabled';
    public const string PAUSED_REASON_TYPE_DISABLED_ON_SERVER = 'type_disabled_on_server';
    public const string STATE_ACTIVE = 'active';
    public const string STATE_FAILING = 'failing';
    public const string STATE_PAUSED = 'paused';
    public const string STATE_STOPPING = 'stopping';
    public const string STOP_REASON_DISABLED = 'disabled';
    public const string STOP_REASON_INTEGRATION_DELETED = 'integration_deleted';
    public const string STOP_REASON_INTEGRATION_DISABLED = 'integration_disabled';

    /**
     * @var int|null
     */
    public ?int $consecutiveFailures = null;

    /**
     * @var string|null
     */
    public ?string $failingSince = null;

    /**
     * @var array<mixed>|null
     */
    public ?array $lastError = null;

    /**
     * Time of the last delivered event
     *
     * @var string|null
     */
    public ?string $lastEventAt = null;

    /**
     * @var string|null
     */
    public ?string $lastSuccessAt = null;

    /**
     * @var string|null
     */
    public ?string $nextAttemptAt = null;

    /**
     * Detail endpoint only.
     *
     * @var string|null
     */
    public ?string $oldestPendingAt = null;

    /**
     * Known values: integration_disabled, type_disabled_on_server.
     *
     * @var string|null
     */
    public ?string $pausedReason = null;

    /**
     * Events waiting after the cursor, capped at 1000. Detail endpoint only.
     *
     * @var int|null
     */
    public ?int $pendingCount = null;

    /**
     * Known values: active, failing, paused, stopping.
     *
     * @var string|null
     */
    public ?string $state = null;

    /**
     * Known values: disabled, integration_disabled, integration_deleted.
     *
     * @var string|null
     */
    public ?string $stopReason = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['consecutiveFailures'] ?? null;
        if (\is_int($v)) {
            $m->consecutiveFailures = $v;
            unset($extra['consecutiveFailures']);
        }

        $v = $data['failingSince'] ?? null;
        if (\is_string($v)) {
            $m->failingSince = $v;
            unset($extra['failingSince']);
        }

        $v = $data['lastError'] ?? null;
        if (\is_array($v)) {
            $m->lastError = $v;
            unset($extra['lastError']);
        }

        $v = $data['lastEventAt'] ?? null;
        if (\is_string($v)) {
            $m->lastEventAt = $v;
            unset($extra['lastEventAt']);
        }

        $v = $data['lastSuccessAt'] ?? null;
        if (\is_string($v)) {
            $m->lastSuccessAt = $v;
            unset($extra['lastSuccessAt']);
        }

        $v = $data['nextAttemptAt'] ?? null;
        if (\is_string($v)) {
            $m->nextAttemptAt = $v;
            unset($extra['nextAttemptAt']);
        }

        $v = $data['oldestPendingAt'] ?? null;
        if (\is_string($v)) {
            $m->oldestPendingAt = $v;
            unset($extra['oldestPendingAt']);
        }

        $v = $data['pausedReason'] ?? null;
        if (\is_string($v)) {
            $m->pausedReason = $v;
            unset($extra['pausedReason']);
        }

        $v = $data['pendingCount'] ?? null;
        if (\is_int($v)) {
            $m->pendingCount = $v;
            unset($extra['pendingCount']);
        }

        $v = $data['state'] ?? null;
        if (\is_string($v)) {
            $m->state = $v;
            unset($extra['state']);
        }

        $v = $data['stopReason'] ?? null;
        if (\is_string($v)) {
            $m->stopReason = $v;
            unset($extra['stopReason']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->consecutiveFailures !== null) {
            $out['consecutiveFailures'] = $this->consecutiveFailures;
        }
        if ($this->failingSince !== null) {
            $out['failingSince'] = $this->failingSince;
        }
        if ($this->lastError !== null) {
            $out['lastError'] = $this->lastError;
        }
        if ($this->lastEventAt !== null) {
            $out['lastEventAt'] = $this->lastEventAt;
        }
        if ($this->lastSuccessAt !== null) {
            $out['lastSuccessAt'] = $this->lastSuccessAt;
        }
        if ($this->nextAttemptAt !== null) {
            $out['nextAttemptAt'] = $this->nextAttemptAt;
        }
        if ($this->oldestPendingAt !== null) {
            $out['oldestPendingAt'] = $this->oldestPendingAt;
        }
        if ($this->pausedReason !== null) {
            $out['pausedReason'] = $this->pausedReason;
        }
        if ($this->pendingCount !== null) {
            $out['pendingCount'] = $this->pendingCount;
        }
        if ($this->state !== null) {
            $out['state'] = $this->state;
        }
        if ($this->stopReason !== null) {
            $out['stopReason'] = $this->stopReason;
        }

        return array_merge($out, $this->unknownFields);
    }
}
