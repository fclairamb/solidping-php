<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Display settings of a section, on admin and public payloads.
 */
final class StatusPageSectionSettings extends Model
{
    /**
     * The public page starts the section closed, unless the section is not fully operational (it then
     * always opens). False when unset.
     *
     * @var bool|null
     */
    public ?bool $collapsedByDefault = null;

    /**
     * Number of columns the public page lays the section's rows out in. 1 when unset. Phones always
     * show one column.
     *
     * @var int|null
     */
    public ?int $columns = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['collapsedByDefault'] ?? null;
        if (\is_bool($v)) {
            $m->collapsedByDefault = $v;
            unset($extra['collapsedByDefault']);
        }

        $v = $data['columns'] ?? null;
        if (\is_int($v)) {
            $m->columns = $v;
            unset($extra['columns']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->collapsedByDefault !== null) {
            $out['collapsedByDefault'] = $this->collapsedByDefault;
        }
        if ($this->columns !== null) {
            $out['columns'] = $this->columns;
        }

        return array_merge($out, $this->unknownFields);
    }
}
