<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Set on a check made from a template: a read-only projection of its reserved template labels.
 */
final class TemplateSourceInfo extends Model
{
    public const string KIND_LINKED = 'linked';
    public const string KIND_SOURCE = 'source';
    public const string STATE_BEHIND = 'behind';
    public const string STATE_ORPHAN = 'orphan';
    public const string STATE_UPTODATE = 'upToDate';

    /**
     * The template hash at creation (64 hex characters).
     *
     * @var string|null
     */
    public ?string $hash = null;

    /**
     * Known values: linked, source.
     *
     * @var string|null
     */
    public ?string $kind = null;

    /**
     * @var string|null
     */
    public ?string $ref = null;

    /**
     * On a linked check read alone: `upToDate`, `behind` the template, or `orphan` when the template
     * no longer exists. Known values: upToDate, behind, orphan.
     *
     * @var string|null
     */
    public ?string $state = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['hash'] ?? null;
        if (\is_string($v)) {
            $m->hash = $v;
            unset($extra['hash']);
        }

        $v = $data['kind'] ?? null;
        if (\is_string($v)) {
            $m->kind = $v;
            unset($extra['kind']);
        }

        $v = $data['ref'] ?? null;
        if (\is_string($v)) {
            $m->ref = $v;
            unset($extra['ref']);
        }

        $v = $data['state'] ?? null;
        if (\is_string($v)) {
            $m->state = $v;
            unset($extra['state']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->hash !== null) {
            $out['hash'] = $this->hash;
        }
        if ($this->kind !== null) {
            $out['kind'] = $this->kind;
        }
        if ($this->ref !== null) {
            $out['ref'] = $this->ref;
        }
        if ($this->state !== null) {
            $out['state'] = $this->state;
        }

        return array_merge($out, $this->unknownFields);
    }
}
