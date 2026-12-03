<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Present (check detail, `with=region_freshness`) while some, but fewer than the quorum, of the
 * check's current regions are failing. The check is `warning` and no incident opens. Regions the
 * check no longer runs in never count.
 */
final class RegionalIssue extends Model
{
    /**
     * The effective quorum.
     *
     * @var int|null
     */
    public ?int $failQuorum = null;

    /**
     * @var list<string>|null
     */
    public ?array $failingRegions = null;

    /**
     * The check's current region count.
     *
     * @var int|null
     */
    public ?int $regionCount = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['failQuorum'] ?? null;
        if (\is_int($v)) {
            $m->failQuorum = $v;
            unset($extra['failQuorum']);
        }

        $v = $data['failingRegions'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->failingRegions = $v;
            unset($extra['failingRegions']);
        }

        $v = $data['regionCount'] ?? null;
        if (\is_int($v)) {
            $m->regionCount = $v;
            unset($extra['regionCount']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->failQuorum !== null) {
            $out['failQuorum'] = $this->failQuorum;
        }
        if ($this->failingRegions !== null) {
            $out['failingRegions'] = $this->failingRegions;
        }
        if ($this->regionCount !== null) {
            $out['regionCount'] = $this->regionCount;
        }

        return array_merge($out, $this->unknownFields);
    }
}
