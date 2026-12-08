<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Membership rule of an aggregate status page component (issue #1273). Exactly one of `labels`
 * (every non-internal check carrying ALL these exact key=value labels) or `checkUids` (checks
 * picked by hand, UIDs or slugs on input, stored as UIDs). Membership is materialized by the
 * server when checks or the page change, never computed while rendering. Above 200 matches, the
 * first 200 by name are members. A check can feed any number of aggregates while staying in one
 * group. Unknown keys are a VALIDATION_ERROR. AUTHENTICATED responses only.
 */
final class ResourceSelector extends Model
{
    /**
     * @var list<string>|null
     */
    public ?array $checkUids = null;

    /**
     * @var array<string, string>|null
     */
    public ?array $labels = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['checkUids'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->checkUids = $v;
            unset($extra['checkUids']);
        }

        $v = $data['labels'] ?? null;
        if (self::isMapOf($v, 'is_string')) {
            /** @var array<string, string> $v */
            $m->labels = $v;
            unset($extra['labels']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->checkUids !== null) {
            $out['checkUids'] = $this->checkUids;
        }
        if ($this->labels !== null) {
            $out['labels'] = $this->labels;
        }

        return array_merge($out, $this->unknownFields);
    }
}
