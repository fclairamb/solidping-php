<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * One customer-facing incident on a status page — the PUBLICATION, not the internal incident.
 * The operational `incidents` row carries ack/snooze metadata, an auto-generated title built from
 * the check slug, and probe diagnostics; none of that has a field here.
 */
final class PublicIncident extends Model
{
    public const string SEVERITY_CRITICAL = 'critical';
    public const string SEVERITY_MAJOR = 'major';
    public const string SEVERITY_MINOR = 'minor';
    public const string STATE_IDENTIFIED = 'identified';
    public const string STATE_INVESTIGATING = 'investigating';
    public const string STATE_MONITORING = 'monitoring';
    public const string STATE_RESOLVED = 'resolved';

    /**
     * Public display names of the page resources this incident covers. Resolved by walking the PAGE's
     * own resources, so it can only ever contain names the page already renders.
     *
     * @var list<string>|null
     */
    public ?array $affectedResources = null;

    /**
     * The affected components and their current impact level, worst first. Empty when the incident
     * declares none.
     *
     * @var list<PublicComponentImpact>|null
     */
    public ?array $components = null;

    /**
     * @var string|null
     */
    public ?string $resolvedAt = null;

    /**
     * Display-only public badge. Absent when the operator set none. Known values: minor, major,
     * critical.
     *
     * @var string|null
     */
    public ?string $severity = null;

    /**
     * @var string|null
     */
    public ?string $startedAt = null;

    /**
     * Known values: investigating, identified, monitoring, resolved.
     *
     * @var string|null
     */
    public ?string $state = null;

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

    /**
     * @var list<PublicIncidentUpdate>|null
     */
    public ?array $updates = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['affectedResources'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->affectedResources = $v;
            unset($extra['affectedResources']);
        }

        $v = $data['components'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->components = array_map(static fn(array $x): PublicComponentImpact => PublicComponentImpact::fromArray($x), $v);
            unset($extra['components']);
        }

        $v = $data['resolvedAt'] ?? null;
        if (\is_string($v)) {
            $m->resolvedAt = $v;
            unset($extra['resolvedAt']);
        }

        $v = $data['severity'] ?? null;
        if (\is_string($v)) {
            $m->severity = $v;
            unset($extra['severity']);
        }

        $v = $data['startedAt'] ?? null;
        if (\is_string($v)) {
            $m->startedAt = $v;
            unset($extra['startedAt']);
        }

        $v = $data['state'] ?? null;
        if (\is_string($v)) {
            $m->state = $v;
            unset($extra['state']);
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

        $v = $data['updates'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->updates = array_map(static fn(array $x): PublicIncidentUpdate => PublicIncidentUpdate::fromArray($x), $v);
            unset($extra['updates']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->affectedResources !== null) {
            $out['affectedResources'] = $this->affectedResources;
        }
        if ($this->components !== null) {
            $out['components'] = array_map(static fn(PublicComponentImpact $x): array => $x->toArray(), $this->components);
        }
        if ($this->resolvedAt !== null) {
            $out['resolvedAt'] = $this->resolvedAt;
        }
        if ($this->severity !== null) {
            $out['severity'] = $this->severity;
        }
        if ($this->startedAt !== null) {
            $out['startedAt'] = $this->startedAt;
        }
        if ($this->state !== null) {
            $out['state'] = $this->state;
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
        if ($this->updates !== null) {
            $out['updates'] = array_map(static fn(PublicIncidentUpdate $x): array => $x->toArray(), $this->updates);
        }

        return array_merge($out, $this->unknownFields);
    }
}
