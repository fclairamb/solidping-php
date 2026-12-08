<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * A component displayed on a status page section. It targets a single check (checkUid), a whole
 * check group (checkGroupUid), or an aggregate of checks picked by labels or by hand (selector)
 * — exactly one is set on the authenticated payload. A group or an aggregate renders as ONE
 * component: rolled up status, weighted-average availability across its members, and maintenance
 * from a window on the group or on any member. Its members are never listed publicly. On the
 * public payload an aggregate carries none of checkUid, checkGroupUid or selector.
 */
final class StatusPageResource extends Model
{
    /**
     * Per-resource auto-publish override. ABSENT/null means "inherit the page setting", which is NOT
     * the same as an explicit false — a page can therefore be flipped on or off without rewriting
     * every resource's intent.
     *
     * @var bool|null
     */
    public ?bool $autoPublish = null;

    /**
     * Set when the resource targets a check group.
     *
     * @var string|null
     */
    public ?string $checkGroupUid = null;

    /**
     * Set when the resource targets an individual check.
     *
     * @var string|null
     */
    public ?string $checkUid = null;

    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * @var string|null
     */
    public ?string $explanation = null;

    /**
     * @var string|null
     */
    public ?string $impact = null;

    /**
     * True when the row was materialized by the section's selector and is owned by it (spec
     * 2026-08-29-11). Deleting it, re-targeting it, writing its `position`, or reordering it away from
     * the arrangement the reconciler maintains all answer `409 CONFLICT` — those edits would be
     * undone on the next reconcile, and a write that reports success and then silently reverts is
     * worse than a refusal. Change the selector instead, or add the check manually (which always wins,
     * and takes over the managed row in place). Its `publicName`, `explanation` and `autoPublish` stay
     * editable — the reconciler never touches them. Manual resources in the same section remain
     * freely deletable and reorderable. Absent means a normal manual resource. AUTHENTICATED responses
     * only — the public payload omits it, because a materialized component renders exactly like a
     * manual one and how it got there is operator context.
     *
     * @var bool|null
     */
    public ?bool $managedBySelector = null;

    /**
     * Aggregate only, AUTHENTICATED responses only: how many checks the aggregate currently rolls up.
     *
     * @var int|null
     */
    public ?int $memberCount = null;

    /**
     * @var int|null
     */
    public ?int $position = null;

    /**
     * Display name. Required for an aggregate, which has no check or group name to fall back on.
     *
     * @var string|null
     */
    public ?string $publicName = null;

    /**
     * @var ResourceSelector|null
     */
    public ?ResourceSelector $selector = null;

    /**
     * Aggregate only, AUTHENTICATED responses only: how many checks match the selector before the
     * 200-member cap.
     *
     * @var int|null
     */
    public ?int $selectorMatchTotal = null;

    /**
     * Aggregate only, AUTHENTICATED responses only: hand-picked checks that no longer exist (deleted).
     * They stay in the stored list and are not members.
     *
     * @var list<string>|null
     */
    public ?array $selectorMissingCheckUids = null;

    /**
     * Aggregate only, AUTHENTICATED responses only: true when more than 200 checks match, and only the
     * first 200 by name are members.
     *
     * @var bool|null
     */
    public ?bool $selectorTruncated = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['autoPublish'] ?? null;
        if (\is_bool($v)) {
            $m->autoPublish = $v;
            unset($extra['autoPublish']);
        }

        $v = $data['checkGroupUid'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupUid = $v;
            unset($extra['checkGroupUid']);
        }

        $v = $data['checkUid'] ?? null;
        if (\is_string($v)) {
            $m->checkUid = $v;
            unset($extra['checkUid']);
        }

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
        }

        $v = $data['explanation'] ?? null;
        if (\is_string($v)) {
            $m->explanation = $v;
            unset($extra['explanation']);
        }

        $v = $data['impact'] ?? null;
        if (\is_string($v)) {
            $m->impact = $v;
            unset($extra['impact']);
        }

        $v = $data['managedBySelector'] ?? null;
        if (\is_bool($v)) {
            $m->managedBySelector = $v;
            unset($extra['managedBySelector']);
        }

        $v = $data['memberCount'] ?? null;
        if (\is_int($v)) {
            $m->memberCount = $v;
            unset($extra['memberCount']);
        }

        $v = $data['position'] ?? null;
        if (\is_int($v)) {
            $m->position = $v;
            unset($extra['position']);
        }

        $v = $data['publicName'] ?? null;
        if (\is_string($v)) {
            $m->publicName = $v;
            unset($extra['publicName']);
        }

        $v = $data['selector'] ?? null;
        if (\is_array($v)) {
            $m->selector = ResourceSelector::fromArray($v);
            unset($extra['selector']);
        }

        $v = $data['selectorMatchTotal'] ?? null;
        if (\is_int($v)) {
            $m->selectorMatchTotal = $v;
            unset($extra['selectorMatchTotal']);
        }

        $v = $data['selectorMissingCheckUids'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->selectorMissingCheckUids = $v;
            unset($extra['selectorMissingCheckUids']);
        }

        $v = $data['selectorTruncated'] ?? null;
        if (\is_bool($v)) {
            $m->selectorTruncated = $v;
            unset($extra['selectorTruncated']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->autoPublish !== null) {
            $out['autoPublish'] = $this->autoPublish;
        }
        if ($this->checkGroupUid !== null) {
            $out['checkGroupUid'] = $this->checkGroupUid;
        }
        if ($this->checkUid !== null) {
            $out['checkUid'] = $this->checkUid;
        }
        if ($this->createdAt !== null) {
            $out['createdAt'] = $this->createdAt;
        }
        if ($this->explanation !== null) {
            $out['explanation'] = $this->explanation;
        }
        if ($this->impact !== null) {
            $out['impact'] = $this->impact;
        }
        if ($this->managedBySelector !== null) {
            $out['managedBySelector'] = $this->managedBySelector;
        }
        if ($this->memberCount !== null) {
            $out['memberCount'] = $this->memberCount;
        }
        if ($this->position !== null) {
            $out['position'] = $this->position;
        }
        if ($this->publicName !== null) {
            $out['publicName'] = $this->publicName;
        }
        if ($this->selector !== null) {
            $out['selector'] = $this->selector->toArray();
        }
        if ($this->selectorMatchTotal !== null) {
            $out['selectorMatchTotal'] = $this->selectorMatchTotal;
        }
        if ($this->selectorMissingCheckUids !== null) {
            $out['selectorMissingCheckUids'] = $this->selectorMissingCheckUids;
        }
        if ($this->selectorTruncated !== null) {
            $out['selectorTruncated'] = $this->selectorTruncated;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
