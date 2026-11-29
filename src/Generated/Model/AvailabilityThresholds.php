<?php

// Generated from openapi.yaml (SolidPing v0.59.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * AvailabilityThresholds resource.
 */
final class AvailabilityThresholds extends Model
{
    /**
     * @var int|float|null
     */
    public int|float|null $thresholdDegraded = null;

    /**
     * @var int|float|null
     */
    public int|float|null $thresholdUp = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['thresholdDegraded'] ?? null;
        if (\is_int($v) || \is_float($v)) {
            $m->thresholdDegraded = $v;
            unset($extra['thresholdDegraded']);
        }

        $v = $data['thresholdUp'] ?? null;
        if (\is_int($v) || \is_float($v)) {
            $m->thresholdUp = $v;
            unset($extra['thresholdUp']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->thresholdDegraded !== null) {
            $out['thresholdDegraded'] = $this->thresholdDegraded;
        }
        if ($this->thresholdUp !== null) {
            $out['thresholdUp'] = $this->thresholdUp;
        }

        return array_merge($out, $this->unknownFields);
    }
}
