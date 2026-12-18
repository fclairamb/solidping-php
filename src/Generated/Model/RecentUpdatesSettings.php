<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Recent updates timeline of a status page (including its "Show older updates" control). Replaced
 * as a whole on update; null resets it.
 */
final class RecentUpdatesSettings extends Model
{
    /**
     * Hide the timeline on the public page and omit recentUpdates from the public payload (even with
     * include=updates). RSS/Atom feeds and subscriber digests keep delivering updates. Default false.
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
