<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * UpdateMaintenanceWindowRequest resource.
 */
final class UpdateMaintenanceWindowRequest extends Model
{
    /**
     * @var string|null
     */
    public ?string $description = null;

    /**
     * @var string|null
     */
    public ?string $endAt = null;

    /**
     * @var bool|null
     */
    public ?bool $notifySubscribers = null;

    /**
     * @var string|null
     */
    public ?string $recurrence = null;

    /**
     * @var string|null
     */
    public ?string $recurrenceEnd = null;

    /**
     * @var string|null
     */
    public ?string $startAt = null;

    /**
     * Replaces the published-on pages when present (an empty list unpublishes); omit to keep them.
     *
     * @var list<string>|null
     */
    public ?array $statusPageUids = null;

    /**
     * @var string|null
     */
    public ?string $title = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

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

        $v = $data['startAt'] ?? null;
        if (\is_string($v)) {
            $m->startAt = $v;
            unset($extra['startAt']);
        }

        $v = $data['statusPageUids'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->statusPageUids = $v;
            unset($extra['statusPageUids']);
        }

        $v = $data['title'] ?? null;
        if (\is_string($v)) {
            $m->title = $v;
            unset($extra['title']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->endAt !== null) {
            $out['endAt'] = $this->endAt;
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
        if ($this->startAt !== null) {
            $out['startAt'] = $this->startAt;
        }
        if ($this->statusPageUids !== null) {
            $out['statusPageUids'] = $this->statusPageUids;
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }

        return array_merge($out, $this->unknownFields);
    }
}
