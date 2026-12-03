<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * One announced maintenance occurrence on a public status page.
 */
final class PublicMaintenance extends Model
{
    /**
     * True while the occurrence is in progress.
     *
     * @var bool|null
     */
    public ?bool $active = null;

    /**
     * Public names of the page's own resources the window targets. A resource the page does not show
     * never appears; may be empty (a window can be published on a page that shows none of its checks).
     *
     * @var list<string>|null
     */
    public ?array $affectedResources = null;

    /**
     * Operator-authored plain text (no markdown). Omitted when empty.
     *
     * @var string|null
     */
    public ?string $description = null;

    /**
     * @var string|null
     */
    public ?string $endsAt = null;

    /**
     * @var string|null
     */
    public ?string $startsAt = null;

    /**
     * @var string|null
     */
    public ?string $title = null;

    /**
     * Maintenance window UID (repeated by a recurring window's occurrences).
     *
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['active'] ?? null;
        if (\is_bool($v)) {
            $m->active = $v;
            unset($extra['active']);
        }

        $v = $data['affectedResources'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->affectedResources = $v;
            unset($extra['affectedResources']);
        }

        $v = $data['description'] ?? null;
        if (\is_string($v)) {
            $m->description = $v;
            unset($extra['description']);
        }

        $v = $data['endsAt'] ?? null;
        if (\is_string($v)) {
            $m->endsAt = $v;
            unset($extra['endsAt']);
        }

        $v = $data['startsAt'] ?? null;
        if (\is_string($v)) {
            $m->startsAt = $v;
            unset($extra['startsAt']);
        }

        $v = $data['title'] ?? null;
        if (\is_string($v)) {
            $m->title = $v;
            unset($extra['title']);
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

        if ($this->active !== null) {
            $out['active'] = $this->active;
        }
        if ($this->affectedResources !== null) {
            $out['affectedResources'] = $this->affectedResources;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->endsAt !== null) {
            $out['endsAt'] = $this->endsAt;
        }
        if ($this->startsAt !== null) {
            $out['startsAt'] = $this->startsAt;
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
