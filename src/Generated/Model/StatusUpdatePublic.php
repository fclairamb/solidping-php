<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * StatusUpdatePublic resource.
 */
final class StatusUpdatePublic extends Model
{
    /**
     * @var LocalizedText|null
     */
    public ?LocalizedText $bodyI18n = null;

    /**
     * @var string|null
     */
    public ?string $bodyMarkdown = null;

    /**
     * @var string|null
     */
    public ?string $checkUid = null;

    /**
     * @var string|null
     */
    public ?string $incidentUid = null;

    /**
     * @var string|null
     */
    public ?string $kind = null;

    /**
     * @var string|null
     */
    public ?string $linkUrl = null;

    /**
     * @var string|null
     */
    public ?string $publishedAt = null;

    /**
     * @var string|null
     */
    public ?string $sectionUid = null;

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

        $v = $data['checkUid'] ?? null;
        if (\is_string($v)) {
            $m->checkUid = $v;
            unset($extra['checkUid']);
        }

        $v = $data['incidentUid'] ?? null;
        if (\is_string($v)) {
            $m->incidentUid = $v;
            unset($extra['incidentUid']);
        }

        $v = $data['kind'] ?? null;
        if (\is_string($v)) {
            $m->kind = $v;
            unset($extra['kind']);
        }

        $v = $data['linkUrl'] ?? null;
        if (\is_string($v)) {
            $m->linkUrl = $v;
            unset($extra['linkUrl']);
        }

        $v = $data['publishedAt'] ?? null;
        if (\is_string($v)) {
            $m->publishedAt = $v;
            unset($extra['publishedAt']);
        }

        $v = $data['sectionUid'] ?? null;
        if (\is_string($v)) {
            $m->sectionUid = $v;
            unset($extra['sectionUid']);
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
        if ($this->checkUid !== null) {
            $out['checkUid'] = $this->checkUid;
        }
        if ($this->incidentUid !== null) {
            $out['incidentUid'] = $this->incidentUid;
        }
        if ($this->kind !== null) {
            $out['kind'] = $this->kind;
        }
        if ($this->linkUrl !== null) {
            $out['linkUrl'] = $this->linkUrl;
        }
        if ($this->publishedAt !== null) {
            $out['publishedAt'] = $this->publishedAt;
        }
        if ($this->sectionUid !== null) {
            $out['sectionUid'] = $this->sectionUid;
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
