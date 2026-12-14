<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * UpdateStatusPageRequest resource.
 */
final class UpdateStatusPageRequest extends Model
{
    public const string AUTO_RESOLVE_ALWAYS = 'always';
    public const string AUTO_RESOLVE_IF_UNTOUCHED = 'if_untouched';
    public const string AUTO_RESOLVE_NEVER = 'never';
    public const string VISIBILITY_PASSWORD = 'password';
    public const string VISIBILITY_PRIVATE = 'private';
    public const string VISIBILITY_PUBLIC = 'public';

    /**
     * Turn automatic incident publication on or off for this page. Omit the field to leave it
     * unchanged.
     *
     * @var bool|null
     */
    public ?bool $autoPublish = null;

    /**
     * Debounce before an incident becomes public. 0 is legal and publishes immediately. Omit the field
     * to leave it unchanged; outside 0–86400 is a VALIDATION_ERROR.
     *
     * @var int|null
     */
    public ?int $autoPublishDelaySeconds = null;

    /**
     * What an auto-created publication does when its incident resolves. Omit the field to leave it
     * unchanged; any other value is a VALIDATION_ERROR. Known values: always, if_untouched, never.
     *
     * @var string|null
     */
    public ?string $autoResolve = null;

    /**
     * Set/replace the custom stylesheet, or clear it with an empty string. Omit the field to leave it
     * unchanged. Max 64 KB; @import is rejected (VALIDATION_ERROR).
     *
     * @var string|null
     */
    public ?string $customCss = null;

    /**
     * Set/change the custom domain (non-empty), or clear it (null or ""). Omit the field to leave the
     * domain unchanged. Setting a new domain generates a fresh verification token and resets
     * verification.
     *
     * @var string|null
     */
    public ?string $customDomain = null;

    /**
     * @var string|null
     */
    public ?string $description = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * @var bool|null
     */
    public ?bool $hideBranding = null;

    /**
     * Deprecated, use historyPeriod. Only read when historyPeriod is absent; a value outside 1..90 is
     * `422 VALIDATION_ERROR`.
     *
     * @var int|null
     */
    public ?int $historyDays = null;

    /**
     * @var string|null
     */
    public ?string $historyPeriod = null;

    /**
     * @var bool|null
     */
    public ?bool $isDefault = null;

    /**
     * @var string|null
     */
    public ?string $language = null;

    /**
     * How many days back the public page lists a published maintenance window that already ended
     * (default 7). 0 hides the past block. Outside 0-90 is a VALIDATION_ERROR.
     *
     * @var int|null
     */
    public ?int $maintenancePastDays = null;

    /**
     * How many days ahead the public page announces a published maintenance window (default 7). 0
     * hides the upcoming block. Outside 0-90 is a VALIDATION_ERROR.
     *
     * @var int|null
     */
    public ?int $maintenanceUpcomingDays = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * WRITE-ONLY. A non-empty value sets/replaces the unlock password (invalidating every outstanding
     * unlock cookie); "" clears it (refused while visibility is still "password"); omitting it leaves
     * the stored one untouched.
     *
     * @var string|null
     */
    public ?string $password = null;

    /**
     * Whether DEGRADED incidents auto-publish to this page. False everywhere by default: a page that
     * announces outages has not thereby agreed to announce "7 of the last 60 probes failed, currently
     * up".
     *
     * @var bool|null
     */
    public ?bool $publishDegraded = null;

    /**
     * How often the public page refreshes itself, in seconds (default 30). 0 turns the automatic
     * refresh off (TV mode keeps polling). Any other value than 0, 15, 30, 60 or 300 is a
     * VALIDATION_ERROR. The page, summary and publications reads send a Cache-Control max-age of the
     * interval, clamped to 15-60 s.
     *
     * @var int|null
     */
    public ?int $refreshIntervalSeconds = null;

    /**
     * No deep merge. Omit the field to leave settings untouched entirely. When present, each top-level
     * section provided (e.g. availability) replaces that section wholly (not a field-by-field merge);
     * an explicit `null` section resets it to defaults; a section not mentioned is left untouched.
     * Unknown keys are rejected (VALIDATION_ERROR). The effective thresholds (submitted or default)
     * must satisfy 0 < thresholdDegraded < thresholdUp <= 100.
     *
     * @var StatusPageSettings|null
     */
    public ?StatusPageSettings $settings = null;

    /**
     * @var bool|null
     */
    public ?bool $showAvailability = null;

    /**
     * @var bool|null
     */
    public ?bool $showResponseTime = null;

    /**
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * Known values: public, private, password.
     *
     * @var string|null
     */
    public ?string $visibility = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['autoPublish'] ?? null;
        if (\is_bool($v)) {
            $m->autoPublish = $v;
            unset($extra['autoPublish']);
        }

        $v = $data['autoPublishDelaySeconds'] ?? null;
        if (\is_int($v)) {
            $m->autoPublishDelaySeconds = $v;
            unset($extra['autoPublishDelaySeconds']);
        }

        $v = $data['autoResolve'] ?? null;
        if (\is_string($v)) {
            $m->autoResolve = $v;
            unset($extra['autoResolve']);
        }

        $v = $data['customCss'] ?? null;
        if (\is_string($v)) {
            $m->customCss = $v;
            unset($extra['customCss']);
        }

        $v = $data['customDomain'] ?? null;
        if (\is_string($v)) {
            $m->customDomain = $v;
            unset($extra['customDomain']);
        }

        $v = $data['description'] ?? null;
        if (\is_string($v)) {
            $m->description = $v;
            unset($extra['description']);
        }

        $v = $data['enabled'] ?? null;
        if (\is_bool($v)) {
            $m->enabled = $v;
            unset($extra['enabled']);
        }

        $v = $data['hideBranding'] ?? null;
        if (\is_bool($v)) {
            $m->hideBranding = $v;
            unset($extra['hideBranding']);
        }

        $v = $data['historyDays'] ?? null;
        if (\is_int($v)) {
            $m->historyDays = $v;
            unset($extra['historyDays']);
        }

        $v = $data['historyPeriod'] ?? null;
        if (\is_string($v)) {
            $m->historyPeriod = $v;
            unset($extra['historyPeriod']);
        }

        $v = $data['isDefault'] ?? null;
        if (\is_bool($v)) {
            $m->isDefault = $v;
            unset($extra['isDefault']);
        }

        $v = $data['language'] ?? null;
        if (\is_string($v)) {
            $m->language = $v;
            unset($extra['language']);
        }

        $v = $data['maintenancePastDays'] ?? null;
        if (\is_int($v)) {
            $m->maintenancePastDays = $v;
            unset($extra['maintenancePastDays']);
        }

        $v = $data['maintenanceUpcomingDays'] ?? null;
        if (\is_int($v)) {
            $m->maintenanceUpcomingDays = $v;
            unset($extra['maintenanceUpcomingDays']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['password'] ?? null;
        if (\is_string($v)) {
            $m->password = $v;
            unset($extra['password']);
        }

        $v = $data['publishDegraded'] ?? null;
        if (\is_bool($v)) {
            $m->publishDegraded = $v;
            unset($extra['publishDegraded']);
        }

        $v = $data['refreshIntervalSeconds'] ?? null;
        if (\is_int($v)) {
            $m->refreshIntervalSeconds = $v;
            unset($extra['refreshIntervalSeconds']);
        }

        $v = $data['settings'] ?? null;
        if (\is_array($v)) {
            $m->settings = StatusPageSettings::fromArray($v);
            unset($extra['settings']);
        }

        $v = $data['showAvailability'] ?? null;
        if (\is_bool($v)) {
            $m->showAvailability = $v;
            unset($extra['showAvailability']);
        }

        $v = $data['showResponseTime'] ?? null;
        if (\is_bool($v)) {
            $m->showResponseTime = $v;
            unset($extra['showResponseTime']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['visibility'] ?? null;
        if (\is_string($v)) {
            $m->visibility = $v;
            unset($extra['visibility']);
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
        if ($this->autoPublishDelaySeconds !== null) {
            $out['autoPublishDelaySeconds'] = $this->autoPublishDelaySeconds;
        }
        if ($this->autoResolve !== null) {
            $out['autoResolve'] = $this->autoResolve;
        }
        if ($this->customCss !== null) {
            $out['customCss'] = $this->customCss;
        }
        if ($this->customDomain !== null) {
            $out['customDomain'] = $this->customDomain;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->hideBranding !== null) {
            $out['hideBranding'] = $this->hideBranding;
        }
        if ($this->historyDays !== null) {
            $out['historyDays'] = $this->historyDays;
        }
        if ($this->historyPeriod !== null) {
            $out['historyPeriod'] = $this->historyPeriod;
        }
        if ($this->isDefault !== null) {
            $out['isDefault'] = $this->isDefault;
        }
        if ($this->language !== null) {
            $out['language'] = $this->language;
        }
        if ($this->maintenancePastDays !== null) {
            $out['maintenancePastDays'] = $this->maintenancePastDays;
        }
        if ($this->maintenanceUpcomingDays !== null) {
            $out['maintenanceUpcomingDays'] = $this->maintenanceUpcomingDays;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->password !== null) {
            $out['password'] = $this->password;
        }
        if ($this->publishDegraded !== null) {
            $out['publishDegraded'] = $this->publishDegraded;
        }
        if ($this->refreshIntervalSeconds !== null) {
            $out['refreshIntervalSeconds'] = $this->refreshIntervalSeconds;
        }
        if ($this->settings !== null) {
            $out['settings'] = $this->settings->toArray();
        }
        if ($this->showAvailability !== null) {
            $out['showAvailability'] = $this->showAvailability;
        }
        if ($this->showResponseTime !== null) {
            $out['showResponseTime'] = $this->showResponseTime;
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->visibility !== null) {
            $out['visibility'] = $this->visibility;
        }

        return array_merge($out, $this->unknownFields);
    }
}
