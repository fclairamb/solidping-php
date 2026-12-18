<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Channel resource.
 */
final class Channel extends Model
{
    /**
     * @var AuditStream|null
     */
    public ?AuditStream $auditStream = null;

    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * @var bool|null
     */
    public ?bool $isDefault = null;

    /**
     * Latest failed notification delivery through this channel, not followed by a later success.
     * Omitted when the last delivery succeeded or none happened.
     *
     * @var array<mixed>|null
     */
    public ?array $lastDeliveryError = null;

    /**
     * Name of the `sp apply` manifest that owns this channel.
     *
     * @var string|null
     */
    public ?string $managedBy = null;

    /**
     * True when credential settings were masked because the caller is not an org admin: webhook URLs
     * (`settings.webhook_url` of discord, googlechat, mattermost, msteams and slack-webhook,
     * `settings.url` of webhook) keep only their scheme and host (`https://hooks.slack.com/…`), and
     * webhook header values and signing secrets become `…`. Absent for admins, owners and super
     * admins, who get the stored values.
     *
     * @var bool|null
     */
    public ?bool $masked = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * Names of the webhook or otlp-logs headers sealed at rest (`settings.secretHeaders`), sorted.
     * Their values are never returned.
     *
     * @var list<string>|null
     */
    public ?array $secretHeaderNames = null;

    /**
     * Public (non-secret) settings for the channel
     *
     * @var array<mixed>|null
     */
    public ?array $settings = null;

    /**
     * Names of settings stored encrypted (values omitted)
     *
     * @var list<string>|null
     */
    public ?array $settingsPrivateKeys = null;

    /**
     * Optional per-organization-unique manifest key set by `sp apply`.
     *
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * Integration type (slack, discord, webhook, email, otlp-logs, syslog, ...)
     *
     * @var string|null
     */
    public ?string $type = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * @var string|null
     */
    public ?string $updatedAt = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['auditStream'] ?? null;
        if (\is_array($v)) {
            $m->auditStream = AuditStream::fromArray($v);
            unset($extra['auditStream']);
        }

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
        }

        $v = $data['enabled'] ?? null;
        if (\is_bool($v)) {
            $m->enabled = $v;
            unset($extra['enabled']);
        }

        $v = $data['isDefault'] ?? null;
        if (\is_bool($v)) {
            $m->isDefault = $v;
            unset($extra['isDefault']);
        }

        $v = $data['lastDeliveryError'] ?? null;
        if (\is_array($v)) {
            $m->lastDeliveryError = $v;
            unset($extra['lastDeliveryError']);
        }

        $v = $data['managedBy'] ?? null;
        if (\is_string($v)) {
            $m->managedBy = $v;
            unset($extra['managedBy']);
        }

        $v = $data['masked'] ?? null;
        if (\is_bool($v)) {
            $m->masked = $v;
            unset($extra['masked']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['secretHeaderNames'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->secretHeaderNames = $v;
            unset($extra['secretHeaderNames']);
        }

        $v = $data['settings'] ?? null;
        if (\is_array($v)) {
            $m->settings = $v;
            unset($extra['settings']);
        }

        $v = $data['settingsPrivateKeys'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->settingsPrivateKeys = $v;
            unset($extra['settingsPrivateKeys']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['type'] ?? null;
        if (\is_string($v)) {
            $m->type = $v;
            unset($extra['type']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $v = $data['updatedAt'] ?? null;
        if (\is_string($v)) {
            $m->updatedAt = $v;
            unset($extra['updatedAt']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->auditStream !== null) {
            $out['auditStream'] = $this->auditStream->toArray();
        }
        if ($this->createdAt !== null) {
            $out['createdAt'] = $this->createdAt;
        }
        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->isDefault !== null) {
            $out['isDefault'] = $this->isDefault;
        }
        if ($this->lastDeliveryError !== null) {
            $out['lastDeliveryError'] = $this->lastDeliveryError;
        }
        if ($this->managedBy !== null) {
            $out['managedBy'] = $this->managedBy;
        }
        if ($this->masked !== null) {
            $out['masked'] = $this->masked;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->secretHeaderNames !== null) {
            $out['secretHeaderNames'] = $this->secretHeaderNames;
        }
        if ($this->settings !== null) {
            $out['settings'] = $this->settings;
        }
        if ($this->settingsPrivateKeys !== null) {
            $out['settingsPrivateKeys'] = $this->settingsPrivateKeys;
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->type !== null) {
            $out['type'] = $this->type;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }
        if ($this->updatedAt !== null) {
            $out['updatedAt'] = $this->updatedAt;
        }

        return array_merge($out, $this->unknownFields);
    }
}
