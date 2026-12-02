<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Embedded check details for incidents
 */
final class IncidentCheck extends Model
{
    /**
     * @var array<mixed>|null
     */
    public ?array $config = null;

    /**
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * @var string|null
     */
    public ?string $type = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['config'] ?? null;
        if (\is_array($v)) {
            $m->config = $v;
            unset($extra['config']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['type'] ?? null;
        if (\is_string($v)) {
            $m->type = $v;
            unset($extra['type']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->config !== null) {
            $out['config'] = $this->config;
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->type !== null) {
            $out['type'] = $this->type;
        }

        return array_merge($out, $this->unknownFields);
    }
}
