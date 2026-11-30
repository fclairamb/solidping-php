<?php

// Generated from openapi.yaml (SolidPing v0.60.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * CursorPagination resource.
 */
final class CursorPagination extends Model
{
    /**
     * Cursor for next page (empty if no more results)
     *
     * @var string|null
     */
    public ?string $cursor = null;

    /**
     * @var int|null
     */
    public ?int $size = null;

    /**
     * @var int|null
     */
    public ?int $total = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['cursor'] ?? null;
        if (\is_string($v)) {
            $m->cursor = $v;
            unset($extra['cursor']);
        }

        $v = $data['size'] ?? null;
        if (\is_int($v)) {
            $m->size = $v;
            unset($extra['size']);
        }

        $v = $data['total'] ?? null;
        if (\is_int($v)) {
            $m->total = $v;
            unset($extra['total']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->cursor !== null) {
            $out['cursor'] = $this->cursor;
        }
        if ($this->size !== null) {
            $out['size'] = $this->size;
        }
        if ($this->total !== null) {
            $out['total'] = $this->total;
        }

        return array_merge($out, $this->unknownFields);
    }
}
