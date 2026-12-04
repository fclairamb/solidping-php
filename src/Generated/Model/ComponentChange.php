<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * One impact change an update made. `from` is `operational` when the component was not affected
 * yet; `to` is `operational` when it was removed (resolving closes every level).
 */
final class ComponentChange extends Model
{
    /**
     * @var string|null
     */
    public ?string $from = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * @var string|null
     */
    public ?string $resourceUid = null;

    /**
     * @var string|null
     */
    public ?string $to = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['from'] ?? null;
        if (\is_string($v)) {
            $m->from = $v;
            unset($extra['from']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['resourceUid'] ?? null;
        if (\is_string($v)) {
            $m->resourceUid = $v;
            unset($extra['resourceUid']);
        }

        $v = $data['to'] ?? null;
        if (\is_string($v)) {
            $m->to = $v;
            unset($extra['to']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->from !== null) {
            $out['from'] = $this->from;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->resourceUid !== null) {
            $out['resourceUid'] = $this->resourceUid;
        }
        if ($this->to !== null) {
            $out['to'] = $this->to;
        }

        return array_merge($out, $this->unknownFields);
    }
}
