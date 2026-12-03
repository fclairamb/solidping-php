<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * MaintenanceWindow resource.
 */
final class MaintenanceWindow extends Model
{
    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * @var string|null
     */
    public ?string $createdBy = null;

    /**
     * @var string|null
     */
    public ?string $description = null;

    /**
     * @var string|null
     */
    public ?string $endAt = null;

    /**
     * Name of the `sp apply` manifest that owns this window.
     *
     * @var string|null
     */
    public ?string $managedBy = null;

    /**
     * @var list<MaintenanceWindowOccurrence>|null
     */
    public ?array $nextOccurrences = null;

    /**
     * Mail the subscribers of the selected pages once, when the window is published (not at start or
     * end).
     *
     * @var bool|null
     */
    public ?bool $notifySubscribers = null;

    /**
     * One of: none, daily, weekly, monthly
     *
     * @var string|null
     */
    public ?string $recurrence = null;

    /**
     * @var string|null
     */
    public ?string $recurrenceEnd = null;

    /**
     * Optional per-organization-unique manifest key set by `sp apply`.
     *
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * @var string|null
     */
    public ?string $startAt = null;

    /**
     * Server-computed lifecycle: active, upcoming, past
     *
     * @var string|null
     */
    public ?string $status = null;

    /**
     * Status pages the window is published on (title, description and schedule become public there).
     * Empty means internal.
     *
     * @var list<string>|null
     */
    public ?array $statusPageUids = null;

    /**
     * When the one-shot notification was sent; absent until then.
     *
     * @var string|null
     */
    public ?string $subscribersNotifiedAt = null;

    /**
     * @var string|null
     */
    public ?string $title = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * @var string|null
     */
    public ?string $updatedAt = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
        }

        $v = $data['createdBy'] ?? null;
        if (\is_string($v)) {
            $m->createdBy = $v;
            unset($extra['createdBy']);
        }

        $v = $data['description'] ?? null;
        if (\is_string($v)) {
            $m->description = $v;
            unset($extra['description']);
        }

        $v = $data['endAt'] ?? null;
        if (\is_string($v)) {
            $m->endAt = $v;
            unset($extra['endAt']);
        }

        $v = $data['managedBy'] ?? null;
        if (\is_string($v)) {
            $m->managedBy = $v;
            unset($extra['managedBy']);
        }

        $v = $data['nextOccurrences'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->nextOccurrences = array_map(static fn(array $x): MaintenanceWindowOccurrence => MaintenanceWindowOccurrence::fromArray($x), $v);
            unset($extra['nextOccurrences']);
        }

        $v = $data['notifySubscribers'] ?? null;
        if (\is_bool($v)) {
            $m->notifySubscribers = $v;
            unset($extra['notifySubscribers']);
        }

        $v = $data['recurrence'] ?? null;
        if (\is_string($v)) {
            $m->recurrence = $v;
            unset($extra['recurrence']);
        }

        $v = $data['recurrenceEnd'] ?? null;
        if (\is_string($v)) {
            $m->recurrenceEnd = $v;
            unset($extra['recurrenceEnd']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['startAt'] ?? null;
        if (\is_string($v)) {
            $m->startAt = $v;
            unset($extra['startAt']);
        }

        $v = $data['status'] ?? null;
        if (\is_string($v)) {
            $m->status = $v;
            unset($extra['status']);
        }

        $v = $data['statusPageUids'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->statusPageUids = $v;
            unset($extra['statusPageUids']);
        }

        $v = $data['subscribersNotifiedAt'] ?? null;
        if (\is_string($v)) {
            $m->subscribersNotifiedAt = $v;
            unset($extra['subscribersNotifiedAt']);
        }

        $v = $data['title'] ?? null;
        if (\is_string($v)) {
            $m->title = $v;
            unset($extra['title']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $v = $data['updatedAt'] ?? null;
        if (\is_string($v)) {
            $m->updatedAt = $v;
            unset($extra['updatedAt']);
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
        if ($this->createdBy !== null) {
            $out['createdBy'] = $this->createdBy;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->endAt !== null) {
            $out['endAt'] = $this->endAt;
        }
        if ($this->managedBy !== null) {
            $out['managedBy'] = $this->managedBy;
        }
        if ($this->nextOccurrences !== null) {
            $out['nextOccurrences'] = array_map(static fn(MaintenanceWindowOccurrence $x): array => $x->toArray(), $this->nextOccurrences);
        }
        if ($this->notifySubscribers !== null) {
            $out['notifySubscribers'] = $this->notifySubscribers;
        }
        if ($this->recurrence !== null) {
            $out['recurrence'] = $this->recurrence;
        }
        if ($this->recurrenceEnd !== null) {
            $out['recurrenceEnd'] = $this->recurrenceEnd;
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->startAt !== null) {
            $out['startAt'] = $this->startAt;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status;
        }
        if ($this->statusPageUids !== null) {
            $out['statusPageUids'] = $this->statusPageUids;
        }
        if ($this->subscribersNotifiedAt !== null) {
            $out['subscribersNotifiedAt'] = $this->subscribersNotifiedAt;
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }
        if ($this->updatedAt !== null) {
            $out['updatedAt'] = $this->updatedAt;
        }

        return array_merge($out, $this->unknownFields);
    }
}
