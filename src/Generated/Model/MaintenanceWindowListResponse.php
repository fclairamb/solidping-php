<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * MaintenanceWindowListResponse resource.
 */
final class MaintenanceWindowListResponse extends Model
{
    /**
     * @var list<MaintenanceWindow>|null
     */
    public ?array $data = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['data'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->data = array_map(static fn(array $x): MaintenanceWindow => MaintenanceWindow::fromArray($x), $v);
            unset($extra['data']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->data !== null) {
            $out['data'] = array_map(static fn(MaintenanceWindow $x): array => $x->toArray(), $this->data);
        }

        return array_merge($out, $this->unknownFields);
    }
}
