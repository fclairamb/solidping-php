<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Past-incidents history section of a status page (the collapsed "Show past incidents" block).
 * Replaced as a whole on update; null resets it.
 */
final class PastIncidentsSettings extends Model
{
    /**
     * Hide that section on the public page. The public incidents endpoint, feeds and TV-mode resolved
     * tiles keep answering. Default false.
     *
     * @var bool|null
     */
    public ?bool $hidden = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['hidden'] ?? null;
        if (\is_bool($v)) {
            $m->hidden = $v;
            unset($extra['hidden']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->hidden !== null) {
            $out['hidden'] = $this->hidden;
        }

        return array_merge($out, $this->unknownFields);
    }
}
