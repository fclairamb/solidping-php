<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Visitor subscription widget of a status page (email double opt-in and RSS/Atom link). Replaced
 * as a whole on update; null resets it.
 */
final class SubscriptionsSettings extends Model
{
    /**
     * Hide the widget on the public page. The subscribe endpoints and the feeds keep answering.
     * Default false.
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
