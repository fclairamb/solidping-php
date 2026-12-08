<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * IncidentDetail resource.
 */
final class IncidentDetail extends Model
{
    public const string KIND_CHECK = 'check';
    public const string KIND_DEGRADED = 'degraded';
    public const string KIND_SLO_BURN = 'slo_burn';
    public const string SEVERITY_CRITICAL = 'critical';
    public const string SEVERITY_MAJOR = 'major';
    public const string SEVERITY_MINOR = 'minor';
    public const string SOURCE_CHECK = 'check';
    public const string SOURCE_DECLARED = 'declared';
    public const string STATE_ACTIVE = 'active';
    public const string STATE_RESOLVED = 'resolved';

    /**
     * @var string|null
     */
    public ?string $acknowledgedAt = null;

    /**
     * UID of the SolidPing user credited with the acknowledgment. **Present only when the acker maps
     * to a platform account** — the dashboard, a magic link whose recipient address matches a user,
     * or a linked Telegram chat. A Slack, Discord or phone acknowledgment leaves this null, because
     * those people have no `users` row. Read `acknowledgedByActor` to render an attribution; this
     * field alone says "nobody" for the majority of real acknowledgments.
     *
     * @var string|null
     */
    public ?string $acknowledgedBy = null;

    /**
     * Resolved, display-ready identity of the acker: a name to render and the channel it came from.
     * Derived from the `users` row when `acknowledgedBy` is set, and from the `incident.acknowledged`
     * event payload otherwise. **Returned by the DETAIL endpoint and by `POST .../ack` only.** The
     * list endpoint omits it — resolving it costs a user lookup and an event lookup per incident,
     * which a 100-row page cannot afford.
     *
     * @var IncidentActor|null
     */
    public ?IncidentActor $acknowledgedByActor = null;

    /**
     * Evidence blobs attached to this incident (spec 2026-08-21-01). Present on the DETAIL endpoint
     * only — the list endpoint never populates it. Today the only kind is `screenshot`: the image a
     * browser check captured when the incident opened or reopened, for checks with the browser
     * `screenshot` option enabled. Captures are WebP (`image/webp`); read the entry's `mimeType`
     * rather than assuming a format. **Operator-only, exactly like `details`.** Each entry carries a
     * short-lived SIGNED download URL, so it is never serialized onto a status page or a subscriber
     * payload.
     *
     * @var list<IncidentAttachment>|null
     */
    public ?array $attachments = null;

    /**
     * @var IncidentCheck|null
     */
    public ?IncidentCheck $check = null;

    /**
     * @var string|null
     */
    public ?string $checkName = null;

    /**
     * @var string|null
     */
    public ?string $checkSlug = null;

    /**
     * The incident's check. Absent on a declared incident that names no check (`source: declared`).
     *
     * @var string|null
     */
    public ?string $checkUid = null;

    /**
     * @var string|null
     */
    public ?string $description = null;

    /**
     * Snapshot of the failing result captured at incident open/reopen: `failure_reason` (string),
     * `first_result` (object — resultUid/status/region/duration/periodStart/output), and, after a
     * relapse, `last_failure` (same shape as `first_result`). `failureResponse` (object) is present
     * only for HTTP checks with `capture_failure_response` enabled that failed AFTER receiving a
     * response: what the probe saw at the incident's current onset — `url`, `statusLine`,
     * `statusCode`, `headers` (sensitive values replaced with `[redacted]`; request headers are never
     * captured), `body` (16 KiB cap, with `truncated` and the original `contentLength`),
     * `contentType`, `bodyBytes`, `bodySha256`, `binary` (true when only metadata was kept),
     * `capturedAt`, `remoteAddr` and `region`. It is overwritten on reopen, and dropped when the new
     * onset has no capture. **This block is operator-only — it is never serialized onto a status
     * page or a subscriber payload.**
     *
     * @var array<mixed>|null
     */
    public ?array $details = null;

    /**
     * @var string|null
     */
    public ?string $escalatedAt = null;

    /**
     * @var int|null
     */
    public ?int $failureCount = null;

    /**
     * The check's flap count at the moment this incident opened or last reopened — a snapshot, not a
     * live value. 0 (omitted) means it opened at the base level, not escalated by the
     * adaptive-recovery flapping layer.
     *
     * @var int|null
     */
    public ?int $flapLevel = null;

    /**
     * What the incident is ABOUT: `check` (an outage), `slo_burn` (an error-budget burn-rate alert) or
     * `degraded` (a check that fails intermittently or answers far slower than usual — the target
     * may well be up right now). Known values: check, slo_burn, degraded.
     *
     * @var string|null
     */
    public ?string $kind = null;

    /**
     * Short per-organization incident reference, rendered as `#42` in the dashboard, Slack and
     * Telegram. Assigned at creation, never reused.
     *
     * @var int|null
     */
    public ?int $number = null;

    /**
     * Markdown post-mortem. Returned by the detail endpoint and the post-mortem endpoints only.
     *
     * @var string|null
     */
    public ?string $postmortem = null;

    /**
     * @var string|null
     */
    public ?string $postmortemUpdatedAt = null;

    /**
     * @var string|null
     */
    public ?string $postmortemUpdatedBy = null;

    /**
     * @var string|null
     */
    public ?string $resolvedAt = null;

    /**
     * Declared incidents only. Known values: critical, major, minor.
     *
     * @var string|null
     */
    public ?string $severity = null;

    /**
     * Who opened the incident: `check` (the check pipeline, auto-resolved on recovery) or `declared`
     * (a human, from Slack or the API; only a human resolves it). Known values: check, declared.
     *
     * @var string|null
     */
    public ?string $source = null;

    /**
     * @var string|null
     */
    public ?string $startedAt = null;

    /**
     * Known values: active, resolved.
     *
     * @var string|null
     */
    public ?string $state = null;

    /**
     * The checks and check groups a declared incident covers. Present on every declared incident,
     * absent on the others.
     *
     * @var list<IncidentTarget>|null
     */
    public ?array $targets = null;

    /**
     * @var string|null
     */
    public ?string $title = null;

    /**
     * @var LocalizedText|null
     */
    public ?LocalizedText $titleI18n = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['acknowledgedAt'] ?? null;
        if (\is_string($v)) {
            $m->acknowledgedAt = $v;
            unset($extra['acknowledgedAt']);
        }

        $v = $data['acknowledgedBy'] ?? null;
        if (\is_string($v)) {
            $m->acknowledgedBy = $v;
            unset($extra['acknowledgedBy']);
        }

        $v = $data['acknowledgedByActor'] ?? null;
        if (\is_array($v)) {
            $m->acknowledgedByActor = IncidentActor::fromArray($v);
            unset($extra['acknowledgedByActor']);
        }

        $v = $data['attachments'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->attachments = array_map(static fn(array $x): IncidentAttachment => IncidentAttachment::fromArray($x), $v);
            unset($extra['attachments']);
        }

        $v = $data['check'] ?? null;
        if (\is_array($v)) {
            $m->check = IncidentCheck::fromArray($v);
            unset($extra['check']);
        }

        $v = $data['checkName'] ?? null;
        if (\is_string($v)) {
            $m->checkName = $v;
            unset($extra['checkName']);
        }

        $v = $data['checkSlug'] ?? null;
        if (\is_string($v)) {
            $m->checkSlug = $v;
            unset($extra['checkSlug']);
        }

        $v = $data['checkUid'] ?? null;
        if (\is_string($v)) {
            $m->checkUid = $v;
            unset($extra['checkUid']);
        }

        $v = $data['description'] ?? null;
        if (\is_string($v)) {
            $m->description = $v;
            unset($extra['description']);
        }

        $v = $data['details'] ?? null;
        if (\is_array($v)) {
            $m->details = $v;
            unset($extra['details']);
        }

        $v = $data['escalatedAt'] ?? null;
        if (\is_string($v)) {
            $m->escalatedAt = $v;
            unset($extra['escalatedAt']);
        }

        $v = $data['failureCount'] ?? null;
        if (\is_int($v)) {
            $m->failureCount = $v;
            unset($extra['failureCount']);
        }

        $v = $data['flapLevel'] ?? null;
        if (\is_int($v)) {
            $m->flapLevel = $v;
            unset($extra['flapLevel']);
        }

        $v = $data['kind'] ?? null;
        if (\is_string($v)) {
            $m->kind = $v;
            unset($extra['kind']);
        }

        $v = $data['number'] ?? null;
        if (\is_int($v)) {
            $m->number = $v;
            unset($extra['number']);
        }

        $v = $data['postmortem'] ?? null;
        if (\is_string($v)) {
            $m->postmortem = $v;
            unset($extra['postmortem']);
        }

        $v = $data['postmortemUpdatedAt'] ?? null;
        if (\is_string($v)) {
            $m->postmortemUpdatedAt = $v;
            unset($extra['postmortemUpdatedAt']);
        }

        $v = $data['postmortemUpdatedBy'] ?? null;
        if (\is_string($v)) {
            $m->postmortemUpdatedBy = $v;
            unset($extra['postmortemUpdatedBy']);
        }

        $v = $data['resolvedAt'] ?? null;
        if (\is_string($v)) {
            $m->resolvedAt = $v;
            unset($extra['resolvedAt']);
        }

        $v = $data['severity'] ?? null;
        if (\is_string($v)) {
            $m->severity = $v;
            unset($extra['severity']);
        }

        $v = $data['source'] ?? null;
        if (\is_string($v)) {
            $m->source = $v;
            unset($extra['source']);
        }

        $v = $data['startedAt'] ?? null;
        if (\is_string($v)) {
            $m->startedAt = $v;
            unset($extra['startedAt']);
        }

        $v = $data['state'] ?? null;
        if (\is_string($v)) {
            $m->state = $v;
            unset($extra['state']);
        }

        $v = $data['targets'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->targets = array_map(static fn(array $x): IncidentTarget => IncidentTarget::fromArray($x), $v);
            unset($extra['targets']);
        }

        $v = $data['title'] ?? null;
        if (\is_string($v)) {
            $m->title = $v;
            unset($extra['title']);
        }

        $v = $data['titleI18n'] ?? null;
        if (\is_array($v)) {
            $m->titleI18n = LocalizedText::fromArray($v);
            unset($extra['titleI18n']);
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

        if ($this->acknowledgedAt !== null) {
            $out['acknowledgedAt'] = $this->acknowledgedAt;
        }
        if ($this->acknowledgedBy !== null) {
            $out['acknowledgedBy'] = $this->acknowledgedBy;
        }
        if ($this->acknowledgedByActor !== null) {
            $out['acknowledgedByActor'] = $this->acknowledgedByActor->toArray();
        }
        if ($this->attachments !== null) {
            $out['attachments'] = array_map(static fn(IncidentAttachment $x): array => $x->toArray(), $this->attachments);
        }
        if ($this->check !== null) {
            $out['check'] = $this->check->toArray();
        }
        if ($this->checkName !== null) {
            $out['checkName'] = $this->checkName;
        }
        if ($this->checkSlug !== null) {
            $out['checkSlug'] = $this->checkSlug;
        }
        if ($this->checkUid !== null) {
            $out['checkUid'] = $this->checkUid;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->details !== null) {
            $out['details'] = $this->details;
        }
        if ($this->escalatedAt !== null) {
            $out['escalatedAt'] = $this->escalatedAt;
        }
        if ($this->failureCount !== null) {
            $out['failureCount'] = $this->failureCount;
        }
        if ($this->flapLevel !== null) {
            $out['flapLevel'] = $this->flapLevel;
        }
        if ($this->kind !== null) {
            $out['kind'] = $this->kind;
        }
        if ($this->number !== null) {
            $out['number'] = $this->number;
        }
        if ($this->postmortem !== null) {
            $out['postmortem'] = $this->postmortem;
        }
        if ($this->postmortemUpdatedAt !== null) {
            $out['postmortemUpdatedAt'] = $this->postmortemUpdatedAt;
        }
        if ($this->postmortemUpdatedBy !== null) {
            $out['postmortemUpdatedBy'] = $this->postmortemUpdatedBy;
        }
        if ($this->resolvedAt !== null) {
            $out['resolvedAt'] = $this->resolvedAt;
        }
        if ($this->severity !== null) {
            $out['severity'] = $this->severity;
        }
        if ($this->source !== null) {
            $out['source'] = $this->source;
        }
        if ($this->startedAt !== null) {
            $out['startedAt'] = $this->startedAt;
        }
        if ($this->state !== null) {
            $out['state'] = $this->state;
        }
        if ($this->targets !== null) {
            $out['targets'] = array_map(static fn(IncidentTarget $x): array => $x->toArray(), $this->targets);
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }
        if ($this->titleI18n !== null) {
            $out['titleI18n'] = $this->titleI18n->toArray();
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
