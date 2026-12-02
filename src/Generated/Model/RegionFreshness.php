<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * One region's freshness for a check.
 */
final class RegionFreshness extends Model
{
    public const string STATUS_DOWN = 'down';
    public const string STATUS_ERROR = 'error';
    public const string STATUS_TIMEOUT = 'timeout';
    public const string STATUS_UP = 'up';
    public const string STATUS_WARNING = 'warning';

    /**
     * Newest real raw result from this region; null for a configured region with none inside the raw
     * retention (about a day).
     *
     * @var string|null
     */
    public ?string $lastResultAt = null;

    /**
     * Region slug, "" for results that carry no region.
     *
     * @var string|null
     */
    public ?string $region = null;

    /**
     * True when lastResultAt is older than staleThresholdSeconds, or missing.
     *
     * @var bool|null
     */
    public ?bool $stale = null;

    /**
     * The region's newest real reading (spec 2026-09-25-10). Kept for checks with two or more regions
     * only; omitted otherwise. Known values: up, warning, down, timeout, error.
     *
     * @var string|null
     */
    public ?string $status = null;

    /**
     * When the region last crossed between failing (down, timeout, error) and passing (up, warning).
     *
     * @var string|null
     */
    public ?string $statusSince = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['lastResultAt'] ?? null;
        if (\is_string($v)) {
            $m->lastResultAt = $v;
            unset($extra['lastResultAt']);
        }

        $v = $data['region'] ?? null;
        if (\is_string($v)) {
            $m->region = $v;
            unset($extra['region']);
        }

        $v = $data['stale'] ?? null;
        if (\is_bool($v)) {
            $m->stale = $v;
            unset($extra['stale']);
        }

        $v = $data['status'] ?? null;
        if (\is_string($v)) {
            $m->status = $v;
            unset($extra['status']);
        }

        $v = $data['statusSince'] ?? null;
        if (\is_string($v)) {
            $m->statusSince = $v;
            unset($extra['statusSince']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->lastResultAt !== null) {
            $out['lastResultAt'] = $this->lastResultAt;
        }
        if ($this->region !== null) {
            $out['region'] = $this->region;
        }
        if ($this->stale !== null) {
            $out['stale'] = $this->stale;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status;
        }
        if ($this->statusSince !== null) {
            $out['statusSince'] = $this->statusSince;
        }

        return array_merge($out, $this->unknownFields);
    }
}
