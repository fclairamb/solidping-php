<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * PublicIncidentUpdate resource.
 */
final class PublicIncidentUpdate extends Model
{
    public const string KIND_IDENTIFIED = 'identified';
    public const string KIND_INFO = 'info';
    public const string KIND_INVESTIGATING = 'investigating';
    public const string KIND_MAINTENANCE = 'maintenance';
    public const string KIND_MONITORING = 'monitoring';
    public const string KIND_RESOLVED = 'resolved';

    /**
     * @var LocalizedText|null
     */
    public ?LocalizedText $bodyI18n = null;

    /**
     * @var string|null
     */
    public ?string $bodyMarkdown = null;

    /**
     * @var list<ComponentChange>|null
     */
    public ?array $componentChanges = null;

    /**
     * Known values: investigating, identified, monitoring, resolved, maintenance, info.
     *
     * @var string|null
     */
    public ?string $kind = null;

    /**
     * @var string|null
     */
    public ?string $publishedAt = null;

    /**
     * @var string|null
     */
    public ?string $title = null;

    /**
     * @var LocalizedText|null
     */
    public ?LocalizedText $titleI18n = null;

    /**
     * @var array<string, TranslationEntry>|null
     */
    public ?array $translations = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['bodyI18n'] ?? null;
        if (\is_array($v)) {
            $m->bodyI18n = LocalizedText::fromArray($v);
            unset($extra['bodyI18n']);
        }

        $v = $data['bodyMarkdown'] ?? null;
        if (\is_string($v)) {
            $m->bodyMarkdown = $v;
            unset($extra['bodyMarkdown']);
        }

        $v = $data['componentChanges'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->componentChanges = array_map(static fn(array $x): ComponentChange => ComponentChange::fromArray($x), $v);
            unset($extra['componentChanges']);
        }

        $v = $data['kind'] ?? null;
        if (\is_string($v)) {
            $m->kind = $v;
            unset($extra['kind']);
        }

        $v = $data['publishedAt'] ?? null;
        if (\is_string($v)) {
            $m->publishedAt = $v;
            unset($extra['publishedAt']);
        }

        $v = $data['title'] ?? null;
        if (\is_string($v)) {
            $m->title = $v;
            unset($extra['title']);
        }

        $v = $data['titleI18n'] ?? null;
        if (\is_array($v)) {
            $m->titleI18n = LocalizedText::fromArray($v);
            unset($extra['titleI18n']);
        }

        $v = $data['translations'] ?? null;
        if (self::isMapOf($v, 'is_array')) {
            /** @var array<string, array<mixed>> $v */
            $m->translations = array_map(static fn(array $x): TranslationEntry => TranslationEntry::fromArray($x), $v);
            unset($extra['translations']);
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

        if ($this->bodyI18n !== null) {
            $out['bodyI18n'] = $this->bodyI18n->toArray();
        }
        if ($this->bodyMarkdown !== null) {
            $out['bodyMarkdown'] = $this->bodyMarkdown;
        }
        if ($this->componentChanges !== null) {
            $out['componentChanges'] = array_map(static fn(ComponentChange $x): array => $x->toArray(), $this->componentChanges);
        }
        if ($this->kind !== null) {
            $out['kind'] = $this->kind;
        }
        if ($this->publishedAt !== null) {
            $out['publishedAt'] = $this->publishedAt;
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }
        if ($this->titleI18n !== null) {
            $out['titleI18n'] = $this->titleI18n->toArray();
        }
        if ($this->translations !== null) {
            $out['translations'] = array_map(static fn(TranslationEntry $x): array => $x->toArray(), $this->translations);
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
