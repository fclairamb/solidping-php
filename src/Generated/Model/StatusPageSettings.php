<?php

// Generated from openapi.yaml (SolidPing v0.59.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Per-page display customization. Typed rather than a free-form map; unknown keys are rejected on
 * write (VALIDATION_ERROR).
 */
final class StatusPageSettings extends Model
{
    /**
     * @var AvailabilitySettings|null
     */
    public ?AvailabilitySettings $availability = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['availability'] ?? null;
        if (\is_array($v)) {
            $m->availability = AvailabilitySettings::fromArray($v);
            unset($extra['availability']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->availability !== null) {
            $out['availability'] = $this->availability->toArray();
        }

        return array_merge($out, $this->unknownFields);
    }
}
