<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * IncidentListResponse resource.
 */
final class IncidentListResponse extends Model
{
    /**
     * @var list<IncidentDetail>|null
     */
    public ?array $data = null;

    /**
     * @var CursorPagination|null
     */
    public ?CursorPagination $pagination = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['data'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->data = array_map(static fn(array $x): IncidentDetail => IncidentDetail::fromArray($x), $v);
            unset($extra['data']);
        }

        $v = $data['pagination'] ?? null;
        if (\is_array($v)) {
            $m->pagination = CursorPagination::fromArray($v);
            unset($extra['pagination']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->data !== null) {
            $out['data'] = array_map(static fn(IncidentDetail $x): array => $x->toArray(), $this->data);
        }
        if ($this->pagination !== null) {
            $out['pagination'] = $this->pagination->toArray();
        }

        return array_merge($out, $this->unknownFields);
    }
}
