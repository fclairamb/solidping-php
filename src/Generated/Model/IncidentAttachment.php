<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * One stored evidence blob hanging off an incident. The bytes are fetched through `downloadUrl`,
 * never inlined.
 */
final class IncidentAttachment extends Model
{
    public const string KIND_SCREENSHOT = 'screenshot';
    public const string KIND_TRACEROUTE = 'traceroute';
    public const string TRIGGER_AGENT_UPLOAD = 'agent-upload';
    public const string TRIGGER_INCIDENT_OPEN = 'incident-open';
    public const string TRIGGER_INCIDENT_REOPEN = 'incident-reopen';

    /**
     * When the probe took the capture. For a screenshot this is a moment AFTER failure detection, not
     * the failing frame itself; for a traceroute it is when the sweep STARTED, which is always after
     * the failing result was already reported.
     *
     * @var string|null
     */
    public ?string $capturedAt = null;

    /**
     * @var string|null
     */
    public ?string $checkUid = null;

    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * RELATIVE, short-lived signed URL (`/pub/files/<uid>?exp=…&sig=…`). Relative so it resolves
     * against whichever host served the dashboard — SolidPing answers on several. Re-signed on every
     * fetch of the incident; do not cache it.
     *
     * @var string|null
     */
    public ?string $downloadUrl = null;

    /**
     * Attachment kind. `screenshot` is an image of what a failing browser check's page looked like —
     * WebP today, and `mimeType` is the authority (the server sniffs the stored bytes and accepts
     * `image/png`, `image/jpeg` and `image/webp`); `traceroute` is a JSON MTR-style path capture
     * (`nettrace.Capture`: mode, hops with address/PTR/loss and min/avg/max RTT) taken after a
     * network-reachability failure opened the incident. Fetch and parse the JSON from `downloadUrl`
     * — it is never inlined into this payload. Known values: screenshot, traceroute.
     *
     * @var string|null
     */
    public ?string $kind = null;

    /**
     * Content type as SNIFFED at write time from the bytes themselves, not as declared by the
     * uploader.
     *
     * @var string|null
     */
    public ?string $mimeType = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * Probing region, stamped server-side from the persisted result row.
     *
     * @var string|null
     */
    public ?string $region = null;

    /**
     * @var int|null
     */
    public ?int $size = null;

    /**
     * What caused the capture to be kept. Known values: incident-open, incident-reopen, agent-upload.
     *
     * @var string|null
     */
    public ?string $trigger = null;

    /**
     * The `files` row uid.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['capturedAt'] ?? null;
        if (\is_string($v)) {
            $m->capturedAt = $v;
            unset($extra['capturedAt']);
        }

        $v = $data['checkUid'] ?? null;
        if (\is_string($v)) {
            $m->checkUid = $v;
            unset($extra['checkUid']);
        }

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
        }

        $v = $data['downloadUrl'] ?? null;
        if (\is_string($v)) {
            $m->downloadUrl = $v;
            unset($extra['downloadUrl']);
        }

        $v = $data['kind'] ?? null;
        if (\is_string($v)) {
            $m->kind = $v;
            unset($extra['kind']);
        }

        $v = $data['mimeType'] ?? null;
        if (\is_string($v)) {
            $m->mimeType = $v;
            unset($extra['mimeType']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['region'] ?? null;
        if (\is_string($v)) {
            $m->region = $v;
            unset($extra['region']);
        }

        $v = $data['size'] ?? null;
        if (\is_int($v)) {
            $m->size = $v;
            unset($extra['size']);
        }

        $v = $data['trigger'] ?? null;
        if (\is_string($v)) {
            $m->trigger = $v;
            unset($extra['trigger']);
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

        if ($this->capturedAt !== null) {
            $out['capturedAt'] = $this->capturedAt;
        }
        if ($this->checkUid !== null) {
            $out['checkUid'] = $this->checkUid;
        }
        if ($this->createdAt !== null) {
            $out['createdAt'] = $this->createdAt;
        }
        if ($this->downloadUrl !== null) {
            $out['downloadUrl'] = $this->downloadUrl;
        }
        if ($this->kind !== null) {
            $out['kind'] = $this->kind;
        }
        if ($this->mimeType !== null) {
            $out['mimeType'] = $this->mimeType;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->region !== null) {
            $out['region'] = $this->region;
        }
        if ($this->size !== null) {
            $out['size'] = $this->size;
        }
        if ($this->trigger !== null) {
            $out['trigger'] = $this->trigger;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
