<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * CreateChannelRequest resource.
 */
final class CreateChannelRequest extends Model
{
    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * @var bool|null
     */
    public ?bool $isDefault = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * @var array<mixed>|null
     */
    public ?array $settings = null;

    /**
     * Channel type (slack, discord, webhook, email, ...)
     *
     * @var string|null
     */
    public ?string $type = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['enabled'] ?? null;
        if (\is_bool($v)) {
            $m->enabled = $v;
            unset($extra['enabled']);
        }

        $v = $data['isDefault'] ?? null;
        if (\is_bool($v)) {
            $m->isDefault = $v;
            unset($extra['isDefault']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['settings'] ?? null;
        if (\is_array($v)) {
            $m->settings = $v;
            unset($extra['settings']);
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

        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->isDefault !== null) {
            $out['isDefault'] = $this->isDefault;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->settings !== null) {
            $out['settings'] = $this->settings;
        }
        if ($this->type !== null) {
            $out['type'] = $this->type;
        }

        return array_merge($out, $this->unknownFields);
    }
}
