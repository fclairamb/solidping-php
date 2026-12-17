<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * The audit stream of the integration, when it has one.
 */
final class AuditStream extends Model
{
    /**
     * @var list<string>|null
     */
    public ?array $categories = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * @var AuditStreamStatus|null
     */
    public ?AuditStreamStatus $status = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['categories'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->categories = $v;
            unset($extra['categories']);
        }

        $v = $data['enabled'] ?? null;
        if (\is_bool($v)) {
            $m->enabled = $v;
            unset($extra['enabled']);
        }

        $v = $data['status'] ?? null;
        if (\is_array($v)) {
            $m->status = AuditStreamStatus::fromArray($v);
            unset($extra['status']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->categories !== null) {
            $out['categories'] = $this->categories;
        }
        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status->toArray();
        }

        return array_merge($out, $this->unknownFields);
    }
}
