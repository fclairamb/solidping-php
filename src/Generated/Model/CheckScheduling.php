<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Read-only scheduling telemetry, derived from the check's per-region scheduler jobs (max across
 * regions). Present only on the check DETAIL response (GET by uid/slug) — never on list
 * responses — and omitted until the check's first run produces a cost signal.
 */
final class CheckScheduling extends Model
{
    /**
     * Smoothed execution cost in milliseconds (EWMA).
     *
     * @var int|float|null
     */
    public int|float|null $costEwmaMs = null;

    /**
     * Smoothed start lateness in milliseconds (EWMA, pure telemetry).
     *
     * @var int|float|null
     */
    public int|float|null $delayEwmaMs = null;

    /**
     * round(100 × costEwmaMs / period in ms) — the share of a runner slot this check permanently
     * occupies. 100 means the check takes as long to run as its period (a full-time slot).
     *
     * @var int|null
     */
    public ?int $dutyCyclePct = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['costEwmaMs'] ?? null;
        if (\is_int($v) || \is_float($v)) {
            $m->costEwmaMs = $v;
            unset($extra['costEwmaMs']);
        }

        $v = $data['delayEwmaMs'] ?? null;
        if (\is_int($v) || \is_float($v)) {
            $m->delayEwmaMs = $v;
            unset($extra['delayEwmaMs']);
        }

        $v = $data['dutyCyclePct'] ?? null;
        if (\is_int($v)) {
            $m->dutyCyclePct = $v;
            unset($extra['dutyCyclePct']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->costEwmaMs !== null) {
            $out['costEwmaMs'] = $this->costEwmaMs;
        }
        if ($this->delayEwmaMs !== null) {
            $out['delayEwmaMs'] = $this->delayEwmaMs;
        }
        if ($this->dutyCyclePct !== null) {
            $out['dutyCyclePct'] = $this->dutyCyclePct;
        }

        return array_merge($out, $this->unknownFields);
    }
}
