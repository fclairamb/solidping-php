<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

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
     * Leave the probes recorded during an active maintenance window out of the page's availability
     * bars and percentages. A bar that failed only during maintenance, or was measured only during it,
     * renders "maintenance". Default true.
     *
     * @var bool|null
     */
    public ?bool $excludeMaintenance = null;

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

        $v = $data['excludeMaintenance'] ?? null;
        if (\is_bool($v)) {
            $m->excludeMaintenance = $v;
            unset($extra['excludeMaintenance']);
        }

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

        if ($this->excludeMaintenance !== null) {
            $out['excludeMaintenance'] = $this->excludeMaintenance;
        }
        if ($this->thresholdDegraded !== null) {
            $out['thresholdDegraded'] = $this->thresholdDegraded;
        }
        if ($this->thresholdUp !== null) {
            $out['thresholdUp'] = $this->thresholdUp;
        }

        return array_merge($out, $this->unknownFields);
    }
}
