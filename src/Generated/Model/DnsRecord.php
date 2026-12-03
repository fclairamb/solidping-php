<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * DnsRecord resource.
 */
final class DnsRecord extends Model
{
    /**
     * Fully-qualified record name to create
     *
     * @var string|null
     */
    public ?string $name = null;

    /**
     * DNS record type. Always "CNAME" since v0.8.0.
     *
     * @var string|null
     */
    public ?string $type = null;

    /**
     * Record value
     *
     * @var string|null
     */
    public ?string $value = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['type'] ?? null;
        if (\is_string($v)) {
            $m->type = $v;
            unset($extra['type']);
        }

        $v = $data['value'] ?? null;
        if (\is_string($v)) {
            $m->value = $v;
            unset($extra['value']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->type !== null) {
            $out['type'] = $this->type;
        }
        if ($this->value !== null) {
            $out['value'] = $this->value;
        }

        return array_merge($out, $this->unknownFields);
    }
}
