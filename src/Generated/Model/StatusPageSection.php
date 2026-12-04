<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * StatusPageSection resource.
 */
final class StatusPageSection extends Model
{
    public const string STATUS_DEGRADED = 'degraded';
    public const string STATUS_DOWN = 'down';
    public const string STATUS_MAINTENANCE = 'maintenance';
    public const string STATUS_OPERATIONAL = 'operational';
    public const string STATUS_PARTIAL = 'partial';
    public const string STATUS_UNKNOWN = 'unknown';

    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * @var int|null
     */
    public ?int $position = null;

    /**
     * @var list<StatusPageResource>|null
     */
    public ?array $resources = null;

    /**
     * The section's dynamic-membership rule, absent on a hand-curated section. Returned on
     * AUTHENTICATED responses only — the public page payload omits it, since a selector spells out
     * the organization's internal label taxonomy.
     *
     * @var StatusPageSectionSelector|null
     */
    public ?StatusPageSectionSelector $selector = null;

    /**
     * True when a group-based selector (`checkGroupUid`) points to a check group that no longer exists
     * in this organization (deleted). The section's managed resources are removed and the section
     * renders empty until the operator picks another rule. Authenticated responses only.
     *
     * @var bool|null
     */
    public ?bool $selectorGroupMissing = null;

    /**
     * How many checks the selector matches in total. Authenticated responses only.
     *
     * @var int|null
     */
    public ?int $selectorMatchTotal = null;

    /**
     * True when the match count exceeds the per-section cap (200) and the section is therefore showing
     * a stable alphabetical prefix. Authenticated responses only.
     *
     * @var bool|null
     */
    public ?bool $selectorTruncated = null;

    /**
     * @var StatusPageSectionSettings|null
     */
    public ?StatusPageSectionSettings $settings = null;

    /**
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * The section's own live status, computed by the server from the same inputs as the page's
     * `overallStatus`. An empty section is `operational`. Public view payloads only. Known values:
     * operational, degraded, partial, down, maintenance, unknown.
     *
     * @var string|null
     */
    public ?string $status = null;

    /**
     * @var StatusCounts|null
     */
    public ?StatusCounts $statusCounts = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['position'] ?? null;
        if (\is_int($v)) {
            $m->position = $v;
            unset($extra['position']);
        }

        $v = $data['resources'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->resources = array_map(static fn(array $x): StatusPageResource => StatusPageResource::fromArray($x), $v);
            unset($extra['resources']);
        }

        $v = $data['selector'] ?? null;
        if (\is_array($v)) {
            $m->selector = StatusPageSectionSelector::fromArray($v);
            unset($extra['selector']);
        }

        $v = $data['selectorGroupMissing'] ?? null;
        if (\is_bool($v)) {
            $m->selectorGroupMissing = $v;
            unset($extra['selectorGroupMissing']);
        }

        $v = $data['selectorMatchTotal'] ?? null;
        if (\is_int($v)) {
            $m->selectorMatchTotal = $v;
            unset($extra['selectorMatchTotal']);
        }

        $v = $data['selectorTruncated'] ?? null;
        if (\is_bool($v)) {
            $m->selectorTruncated = $v;
            unset($extra['selectorTruncated']);
        }

        $v = $data['settings'] ?? null;
        if (\is_array($v)) {
            $m->settings = StatusPageSectionSettings::fromArray($v);
            unset($extra['settings']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['status'] ?? null;
        if (\is_string($v)) {
            $m->status = $v;
            unset($extra['status']);
        }

        $v = $data['statusCounts'] ?? null;
        if (\is_array($v)) {
            $m->statusCounts = StatusCounts::fromArray($v);
            unset($extra['statusCounts']);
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

        if ($this->createdAt !== null) {
            $out['createdAt'] = $this->createdAt;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->position !== null) {
            $out['position'] = $this->position;
        }
        if ($this->resources !== null) {
            $out['resources'] = array_map(static fn(StatusPageResource $x): array => $x->toArray(), $this->resources);
        }
        if ($this->selector !== null) {
            $out['selector'] = $this->selector->toArray();
        }
        if ($this->selectorGroupMissing !== null) {
            $out['selectorGroupMissing'] = $this->selectorGroupMissing;
        }
        if ($this->selectorMatchTotal !== null) {
            $out['selectorMatchTotal'] = $this->selectorMatchTotal;
        }
        if ($this->selectorTruncated !== null) {
            $out['selectorTruncated'] = $this->selectorTruncated;
        }
        if ($this->settings !== null) {
            $out['settings'] = $this->settings->toArray();
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status;
        }
        if ($this->statusCounts !== null) {
            $out['statusCounts'] = $this->statusCounts->toArray();
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
