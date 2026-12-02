<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * MaintenanceWindowOccurrence resource.
 */
final class MaintenanceWindowOccurrence extends Model
{
    /**
     * @var string|null
     */
    public ?string $endAt = null;

    /**
     * @var string|null
     */
    public ?string $startAt = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['endAt'] ?? null;
        if (\is_string($v)) {
            $m->endAt = $v;
            unset($extra['endAt']);
        }

        $v = $data['startAt'] ?? null;
        if (\is_string($v)) {
            $m->startAt = $v;
            unset($extra['startAt']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->endAt !== null) {
            $out['endAt'] = $this->endAt;
        }
        if ($this->startAt !== null) {
            $out['startAt'] = $this->startAt;
        }

        return array_merge($out, $this->unknownFields);
    }
}
