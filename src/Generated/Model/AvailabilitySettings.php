<?php

// Generated from openapi.yaml (SolidPing v0.59.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Customizes the green/amber/red availability thresholds rendered on a status page's bars. Omitted
 * fields fall back to the platform defaults (thresholdUp 99.9, thresholdDegraded 99.0).
 */
final class AvailabilitySettings extends Model
{
    /**
     * Amber floor — pct >= this (and < thresholdUp) renders "degraded"; below it renders "down",
     * subject to the small-bucket calibration guard (a single failed sample never renders down).
     * Default 99.0.
     *
     * @var int|float|null
     */
    public int|float|null $thresholdDegraded = null;

    /**
     * Green floor — pct >= this renders "up". Default 99.9.
     *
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
