<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Snooze target. Provide either an absolute `until` timestamp or a relative `duration` (e.g. "1h",
 * "30m").
 */
final class IncidentSnoozeRequest extends Model
{
    /**
     * Go duration string, e.g. "1h", "30m"
     *
     * @var string|null
     */
    public ?string $duration = null;

    /**
     * @var string|null
     */
    public ?string $reason = null;

    /**
     * @var string|null
     */
    public ?string $until = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['duration'] ?? null;
        if (\is_string($v)) {
            $m->duration = $v;
            unset($extra['duration']);
        }

        $v = $data['reason'] ?? null;
        if (\is_string($v)) {
            $m->reason = $v;
            unset($extra['reason']);
        }

        $v = $data['until'] ?? null;
        if (\is_string($v)) {
            $m->until = $v;
            unset($extra['until']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->duration !== null) {
            $out['duration'] = $this->duration;
        }
        if ($this->reason !== null) {
            $out['reason'] = $this->reason;
        }
        if ($this->until !== null) {
            $out['until'] = $this->until;
        }

        return array_merge($out, $this->unknownFields);
    }
}
