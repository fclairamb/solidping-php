<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Recipe of a sentence the server generated (an incident title, an auto-published status-page
 * entry and its updates): a message key and the values it interpolates, so a client renders the
 * sentence in its reader's language. The literal text next to it stays the fallback for an unknown
 * key. Absent once a person wrote or edited the text.
 */
final class LocalizedText extends Model
{
    /**
     * Message key, namespaced by producer: `incident.title.*` (`down`, `downUnnamed`,
     * `degradedFailures`, `degradedFailuresAvailability`, `degradedSlow`, `sloFastBurn`,
     * `sloSlowBurn`) or `publication.*` (status-page templates).
     *
     * @var string|null
     */
    public ?string $key = null;

    /**
     * Interpolated values. A `publication.*` recipe without `name` stands for an unnamed component.
     *
     * @var array<mixed>|null
     */
    public ?array $params = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['key'] ?? null;
        if (\is_string($v)) {
            $m->key = $v;
            unset($extra['key']);
        }

        $v = $data['params'] ?? null;
        if (\is_array($v)) {
            $m->params = $v;
            unset($extra['params']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->key !== null) {
            $out['key'] = $this->key;
        }
        if ($this->params !== null) {
            $out['params'] = $this->params;
        }

        return array_merge($out, $this->unknownFields);
    }
}
