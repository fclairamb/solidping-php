<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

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
        if ($this->recurrence !== null) {
            $out['recurrence'] = $this->recurrence;
        }
        if ($this->recurrenceEnd !== null) {
            $out['recurrenceEnd'] = $this->recurrenceEnd;
        }
        if ($this->startAt !== null) {
            $out['startAt'] = $this->startAt;
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }

        return array_merge($out, $this->unknownFields);
    }
}
