<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * A section's dynamic-membership rule (spec 2026-08-29-11). Exactly one of `all` / `labels` /
 * `checkGroupUid` is set; `{}` and an empty `labels` object are both rejected, because "select
 * everything" has to be typed out rather than implied. Unknown keys are rejected too: a mistyped
 * rule that silently matches nothing forever is the exact failure dynamic sections exist to
 * remove. The system MATERIALIZES the matching checks as real resources (`managedBySelector:
 * true`), so a check created later appears with no manual action, and one that stops matching is
 * removed. Internal checks are never matched. A check already placed MANUALLY anywhere on the same
 * page is skipped — manual placement always wins. On a `public` page this means every current
 * AND future matching check becomes publicly visible. Prefer a label opt-in such as `{"labels":
 * {"public": "true"}}`, which puts the publish decision on the check itself. A `checkGroupUid`
 * rule accepts the group's UID or slug on input but is always stored and returned as the canonical
 * UID. If the referenced group is deleted, the rule matches nothing: the section's managed
 * resources are dropped, `selectorGroupMissing` is reported to authenticated editors, and the
 * group's former members stop being published.
 */
final class StatusPageSectionSelector extends Model
{
    /**
     * Select every non-internal check in the organization.
     *
     * @var bool|null
     */
    public ?bool $all = null;

    /**
     * Select every check in one check group. Accepts the group's UID or slug on input; stored and
     * returned as the canonical UID, scoped to the status page's organization. A group in another
     * organization or a deleted group is rejected with VALIDATION_ERROR.
     *
     * @var string|null
     */
    public ?string $checkGroupUid = null;

    /**
     * Select checks carrying ALL of these exact key=value labels (AND). Values are exact — there is
     * no existence-only ("*") matching.
     *
     * @var array<string, string>|null
     */
    public ?array $labels = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['all'] ?? null;
        if (\is_bool($v)) {
            $m->all = $v;
            unset($extra['all']);
        }

        $v = $data['checkGroupUid'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupUid = $v;
            unset($extra['checkGroupUid']);
        }

        $v = $data['labels'] ?? null;
        if (self::isMapOf($v, 'is_string')) {
            /** @var array<string, string> $v */
            $m->labels = $v;
            unset($extra['labels']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->all !== null) {
            $out['all'] = $this->all;
        }
        if ($this->checkGroupUid !== null) {
            $out['checkGroupUid'] = $this->checkGroupUid;
        }
        if ($this->labels !== null) {
            $out['labels'] = $this->labels;
        }

        return array_merge($out, $this->unknownFields);
    }
}
