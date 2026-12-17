<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * The audit stream of an integration (webhook only). Omitted on a PATCH: untouched. `categories`
 * omitted on enable: the default set.
 */
final class AuditStreamRequest extends Model
{
    /**
     * Event families to stream (auth, member, integration, escalation_policy, oncall_schedule,
     * status_page, maintenance_window, team, config, org, agent, private_region, check, incident,
     * statuspage, status_update, region, discovery). Never empty when enabled.
     *
     * @var list<string>|null
     */
    public ?array $categories = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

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

        return array_merge($out, $this->unknownFields);
    }
}
