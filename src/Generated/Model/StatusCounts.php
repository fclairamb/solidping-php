<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Tallies the page's resources per overallStatus category.
 */
final class StatusCounts extends Model
{
    /**
     * @var int|null
     */
    public ?int $degraded = null;

    /**
     * @var int|null
     */
    public ?int $down = null;

    /**
     * @var int|null
     */
    public ?int $maintenance = null;

    /**
     * @var int|null
     */
    public ?int $operational = null;

    /**
     * Resources an open incident declares in partial outage.
     *
     * @var int|null
     */
    public ?int $partial = null;

    /**
     * @var int|null
     */
    public ?int $unknown = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['degraded'] ?? null;
        if (\is_int($v)) {
            $m->degraded = $v;
            unset($extra['degraded']);
        }

        $v = $data['down'] ?? null;
        if (\is_int($v)) {
            $m->down = $v;
            unset($extra['down']);
        }

        $v = $data['maintenance'] ?? null;
        if (\is_int($v)) {
            $m->maintenance = $v;
            unset($extra['maintenance']);
        }

        $v = $data['operational'] ?? null;
        if (\is_int($v)) {
            $m->operational = $v;
            unset($extra['operational']);
        }

        $v = $data['partial'] ?? null;
        if (\is_int($v)) {
            $m->partial = $v;
            unset($extra['partial']);
        }

        $v = $data['unknown'] ?? null;
        if (\is_int($v)) {
            $m->unknown = $v;
            unset($extra['unknown']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->degraded !== null) {
            $out['degraded'] = $this->degraded;
        }
        if ($this->down !== null) {
            $out['down'] = $this->down;
        }
        if ($this->maintenance !== null) {
            $out['maintenance'] = $this->maintenance;
        }
        if ($this->operational !== null) {
            $out['operational'] = $this->operational;
        }
        if ($this->partial !== null) {
            $out['partial'] = $this->partial;
        }
        if ($this->unknown !== null) {
            $out['unknown'] = $this->unknown;
        }

        return array_merge($out, $this->unknownFields);
    }
}
