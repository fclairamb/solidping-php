<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * StatusPage resource.
 */
final class StatusPage extends Model
{
    public const string AUTO_RESOLVE_ALWAYS = 'always';
    public const string AUTO_RESOLVE_IF_UNTOUCHED = 'if_untouched';
    public const string AUTO_RESOLVE_NEVER = 'never';
    public const string CUSTOM_DOMAIN_CERT_STATUS_ERROR = 'error';
    public const string CUSTOM_DOMAIN_CERT_STATUS_ISSUED = 'issued';
    public const string CUSTOM_DOMAIN_CERT_STATUS_NONE = 'none';
    public const string CUSTOM_DOMAIN_STATE_ACTIVE = 'active';
    public const string CUSTOM_DOMAIN_STATE_DEMOTED = 'demoted';
    public const string CUSTOM_DOMAIN_STATE_GRACE = 'grace';
    public const string CUSTOM_DOMAIN_STATE_NONE = 'none';
    public const string CUSTOM_DOMAIN_STATE_PENDING = 'pending';
    public const string CUSTOM_DOMAIN_STATUS_UNVERIFIED = 'unverified';
    public const string CUSTOM_DOMAIN_STATUS_VERIFIED = 'verified';
    public const string OVERALL_STATUS_DEGRADED = 'degraded';
    public const string OVERALL_STATUS_DOWN = 'down';
    public const string OVERALL_STATUS_MAINTENANCE = 'maintenance';
    public const string OVERALL_STATUS_OPERATIONAL = 'operational';
    public const string OVERALL_STATUS_PARTIAL = 'partial';
    public const string OVERALL_STATUS_UNKNOWN = 'unknown';
    public const string VISIBILITY_PASSWORD = 'password';
    public const string VISIBILITY_PRIVATE = 'private';
    public const string VISIBILITY_PUBLIC = 'public';

    /**
     * Currently-open incident publications for this page. Same population rule as overallStatus
     * (public view paths only). Every field on them is operator-authored or templated from the page's
     * own public resource names — probe output, error strings and results.output never reach this
     * payload.
     *
     * @var list<PublicIncident>|null
     */
    public ?array $activeIncidents = null;

    /**
     * Whether incidents affecting this page's resources are published automatically as public
     * incidents. FALSE on every page that existed before this feature shipped (the migration
     * deliberately did not opt anyone in retroactively); TRUE by default on pages created since.
     *
     * @var bool|null
     */
    public ?bool $autoPublish = null;

    /**
     * Debounce before an incident becomes public. 0 publishes immediately; an incident that resolves
     * inside this window is never published at all.
     *
     * @var int|null
     */
    public ?int $autoPublishDelaySeconds = null;

    /**
     * What an auto-created publication does when its incident resolves. "if_untouched" (the default)
     * resolves it only while nobody has edited it; once a human owns the narrative the automation
     * posts a "component recovered" note and leaves the final resolve to them. Known values: always,
     * if_untouched, never.
     *
     * @var string|null
     */
    public ?string $autoResolve = null;

    /**
     * The RESOLVED effective availability thresholds (submitted value, or the platform default when
     * unset) — never null, so consumers never need to know the defaults themselves.
     *
     * @var AvailabilityThresholds|null
     */
    public ?AvailabilityThresholds $availabilityThresholds = null;

    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * Operator-authored CSS the public status page injects as a <style> text node, overriding its CSS
     * custom properties (--brand, --background, --card, --border, the status colors, .dark). Unlike
     * the custom-domain fields this IS returned on the public view — the public renderer is its
     * consumer. Max 64 KB, @import rejected.
     *
     * @var string|null
     */
    public ?string $customCss = null;

    /**
     * Customer-owned hostname the page is served on (punycode/ASCII). Present only on the
     * authenticated org endpoints, never on the public view.
     *
     * @var string|null
     */
    public ?string $customDomain = null;

    /**
     * TLS certificate state for the custom domain when the server terminates TLS itself (config
     * acme.enabled). "none" = nothing issued yet (issuance is on-demand, on the first HTTPS request),
     * "issued" = a certificate is in storage, "error" = the last issuance attempt failed (see the
     * server log). Omitted when in-server TLS is disabled or the domain is not verified yet.
     * Authenticated endpoints only. Known values: none, issued, error.
     *
     * @var string|null
     */
    public ?string $customDomainCertStatus = null;

    /**
     * When the domain entered "grace". Absent otherwise. Authenticated endpoints only.
     *
     * @var string|null
     */
    public ?string $customDomainDegradedSince = null;

    /**
     * One-line diagnostic from the last DNS re-check: the verification mode used, the CNAME target
     * expected, what DNS actually returned, and the lookup error if any. Exists so a failing
     * verification is diagnosable from the API instead of by correlating server logs with manual dig
     * runs. Authenticated endpoints only.
     *
     * @var string|null
     */
    public ?string $customDomainLastCheck = null;

    /**
     * The DNS records the customer must create. Since v0.8.0 this is exactly ONE entry: the routing
     * CNAME. Its value is the installation CNAME target in "shared" mode, or the page-specific
     * "<token>.cname.<target>" host in "token" mode (server.custom_domain_cname_mode). The TXT
     * ownership challenge was removed. Authenticated endpoints only.
     *
     * @var list<DnsRecord>|null
     */
    public ?array $customDomainRecords = null;

    /**
     * Custom-domain lifecycle state (spec 2026-08-23-03). "grace" is the one customDomainStatus cannot
     * express: the page is STILL served, but its periodic DNS re-checks are failing and it will stop
     * being served if nothing is done. "demoted" means it already has, and is recoverable — the
     * sweep re-promotes after several consecutive successful checks while a valid certificate is still
     * held. Authenticated endpoints only. Known values: none, pending, active, grace, demoted.
     *
     * @var string|null
     */
    public ?string $customDomainState = null;

    /**
     * Custom-domain verification state. Authenticated endpoints only. Known values: unverified,
     * verified.
     *
     * @var string|null
     */
    public ?string $customDomainStatus = null;

    /**
     * @var string|null
     */
    public ?string $description = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * Public path of the page's uploaded favicon, if any.
     *
     * @var string|null
     */
    public ?string $faviconUrl = null;

    /**
     * Whether a kiosk (TV mode) token is minted for this page. ADMIN payloads only — the public
     * views strip it, and the token itself is returned exactly once, by the POST that mints it.
     *
     * @var bool|null
     */
    public ?bool $hasKioskToken = null;

    /**
     * Whether an unlock password is stored. The hash itself is never serialized.
     *
     * @var bool|null
     */
    public ?bool $hasPassword = null;

    /**
     * On admin payloads: the page's raw white-label opt-in. On the PUBLIC payload: the RESOLVED
     * decision, already ANDed with the org's whiteLabel entitlement.
     *
     * @var bool|null
     */
    public ?bool $hideBranding = null;

    /**
     * Deprecated, kept in sync with historyPeriod. Always within 1..90.
     *
     * @var int|null
     */
    public ?int $historyDays = null;

    /**
     * History window (24h, 7d, 30d, 90d)
     *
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
     * Public path of the page's uploaded logo, if any.
     *
     * @var string|null
     */
    public ?string $logoUrl = null;

    /**
     * The page's maintenance blocks, built from the windows published on this page (an operator picks
     * the pages on the window; nothing is guessed from its checks). Public view paths only; absent on
     * the admin payloads.
     *
     * @var array<mixed>|null
     */
    public ?array $maintenance = null;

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
     * Public `/pub/assets/<file uid>` path of the organization's logo. Omitted when the org has no
     * logo or uses an external URL logo (status0's CSP only allows first-party images). Public view
     * endpoints only.
     *
     * @var string|null
     */
    public ?string $orgLogoUrl = null;

    /**
     * Name of the owning organization. Public view endpoints only.
     *
     * @var string|null
     */
    public ?string $orgName = null;

    /**
     * PAGE-level uptime over the page's own historyPeriod: the arithmetic mean of the per-resource
     * `availability.overallAvailabilityPct` values, with resources that have no data excluded from the
     * mean (never counted as 0 or 100). Omitted when `showAvailability` is false, when no resource has
     * any data, and on the authenticated admin payloads. Public view paths only, like overallStatus.
     *
     * @var int|float|null
     */
    public int|float|null $overallAvailabilityPct = null;

    /**
     * Page-level rollup computed server-side from the live status of every resource on the page, so
     * the public views, the summary endpoint, and the SVG badge always agree. Only populated on the
     * live public view paths (GET /api/v1/status-pages/{org} and GET
     * /api/v1/status-pages/{org}/{slug}) — omitted on the authenticated admin listing, which doesn't
     * load live resource data. Known values: operational, degraded, partial, down, maintenance,
     * unknown.
     *
     * @var string|null
     */
    public ?string $overallStatus = null;

    /**
     * Whether DEGRADED incidents auto-publish to this page. False everywhere by default: a page that
     * announces outages has not thereby agreed to announce "7 of the last 60 probes failed, currently
     * up".
     *
     * @var bool|null
     */
    public ?bool $publishDegraded = null;

    /**
     * @var list<StatusUpdatePublic>|null
     */
    public ?array $recentUpdates = null;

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
     * @var list<StatusPageSection>|null
     */
    public ?array $sections = null;

    /**
     * Per-page display customization, mirroring the storage shape. An unset section (e.g. availability
     * absent) means "using the default". Present on both admin and public payloads.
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
     * Same population rule as overallStatus.
     *
     * @var StatusCounts|null
     */
    public ?StatusCounts $statusCounts = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * Deprecated: ongoing + upcoming occurrences of `maintenance`, kept for one minor version so a
     * cached old status page bundle keeps working. Absent when there are none.
     *
     * @var list<PublicMaintenance>|null
     */
    public ?array $upcomingMaintenance = null;

    /**
     * public = world-readable; private = visible only to signed-in members of the organization (public
     * endpoints answer 404 to everyone else, and always on a custom domain); password = shared with a
     * secret (public endpoints answer 401 STATUS_PAGE_LOCKED until unlocked; signed-in members of the
     * organization skip the unlock). Known values: public, private, password.
     *
     * @var string|null
     */
    public ?string $visibility = null;

    /**
     * Whether the org holds the whiteLabel entitlement. Admin payloads only — plan state is never
     * disclosed publicly.
     *
     * @var bool|null
     */
    public ?bool $whiteLabelAllowed = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['activeIncidents'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->activeIncidents = array_map(static fn(array $x): PublicIncident => PublicIncident::fromArray($x), $v);
            unset($extra['activeIncidents']);
        }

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

        $v = $data['availabilityThresholds'] ?? null;
        if (\is_array($v)) {
            $m->availabilityThresholds = AvailabilityThresholds::fromArray($v);
            unset($extra['availabilityThresholds']);
        }

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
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

        $v = $data['customDomainCertStatus'] ?? null;
        if (\is_string($v)) {
            $m->customDomainCertStatus = $v;
            unset($extra['customDomainCertStatus']);
        }

        $v = $data['customDomainDegradedSince'] ?? null;
        if (\is_string($v)) {
            $m->customDomainDegradedSince = $v;
            unset($extra['customDomainDegradedSince']);
        }

        $v = $data['customDomainLastCheck'] ?? null;
        if (\is_string($v)) {
            $m->customDomainLastCheck = $v;
            unset($extra['customDomainLastCheck']);
        }

        $v = $data['customDomainRecords'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->customDomainRecords = array_map(static fn(array $x): DnsRecord => DnsRecord::fromArray($x), $v);
            unset($extra['customDomainRecords']);
        }

        $v = $data['customDomainState'] ?? null;
        if (\is_string($v)) {
            $m->customDomainState = $v;
            unset($extra['customDomainState']);
        }

        $v = $data['customDomainStatus'] ?? null;
        if (\is_string($v)) {
            $m->customDomainStatus = $v;
            unset($extra['customDomainStatus']);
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

        $v = $data['faviconUrl'] ?? null;
        if (\is_string($v)) {
            $m->faviconUrl = $v;
            unset($extra['faviconUrl']);
        }

        $v = $data['hasKioskToken'] ?? null;
        if (\is_bool($v)) {
            $m->hasKioskToken = $v;
            unset($extra['hasKioskToken']);
        }

        $v = $data['hasPassword'] ?? null;
        if (\is_bool($v)) {
            $m->hasPassword = $v;
            unset($extra['hasPassword']);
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

        $v = $data['logoUrl'] ?? null;
        if (\is_string($v)) {
            $m->logoUrl = $v;
            unset($extra['logoUrl']);
        }

        $v = $data['maintenance'] ?? null;
        if (\is_array($v)) {
            $m->maintenance = $v;
            unset($extra['maintenance']);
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

        $v = $data['orgLogoUrl'] ?? null;
        if (\is_string($v)) {
            $m->orgLogoUrl = $v;
            unset($extra['orgLogoUrl']);
        }

        $v = $data['orgName'] ?? null;
        if (\is_string($v)) {
            $m->orgName = $v;
            unset($extra['orgName']);
        }

        $v = $data['overallAvailabilityPct'] ?? null;
        if (\is_int($v) || \is_float($v)) {
            $m->overallAvailabilityPct = $v;
            unset($extra['overallAvailabilityPct']);
        }

        $v = $data['overallStatus'] ?? null;
        if (\is_string($v)) {
            $m->overallStatus = $v;
            unset($extra['overallStatus']);
        }

        $v = $data['publishDegraded'] ?? null;
        if (\is_bool($v)) {
            $m->publishDegraded = $v;
            unset($extra['publishDegraded']);
        }

        $v = $data['recentUpdates'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->recentUpdates = array_map(static fn(array $x): StatusUpdatePublic => StatusUpdatePublic::fromArray($x), $v);
            unset($extra['recentUpdates']);
        }

        $v = $data['refreshIntervalSeconds'] ?? null;
        if (\is_int($v)) {
            $m->refreshIntervalSeconds = $v;
            unset($extra['refreshIntervalSeconds']);
        }

        $v = $data['sections'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->sections = array_map(static fn(array $x): StatusPageSection => StatusPageSection::fromArray($x), $v);
            unset($extra['sections']);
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

        $v = $data['statusCounts'] ?? null;
        if (\is_array($v)) {
            $m->statusCounts = StatusCounts::fromArray($v);
            unset($extra['statusCounts']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $v = $data['upcomingMaintenance'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->upcomingMaintenance = array_map(static fn(array $x): PublicMaintenance => PublicMaintenance::fromArray($x), $v);
            unset($extra['upcomingMaintenance']);
        }

        $v = $data['visibility'] ?? null;
        if (\is_string($v)) {
            $m->visibility = $v;
            unset($extra['visibility']);
        }

        $v = $data['whiteLabelAllowed'] ?? null;
        if (\is_bool($v)) {
            $m->whiteLabelAllowed = $v;
            unset($extra['whiteLabelAllowed']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->activeIncidents !== null) {
            $out['activeIncidents'] = array_map(static fn(PublicIncident $x): array => $x->toArray(), $this->activeIncidents);
        }
        if ($this->autoPublish !== null) {
            $out['autoPublish'] = $this->autoPublish;
        }
        if ($this->autoPublishDelaySeconds !== null) {
            $out['autoPublishDelaySeconds'] = $this->autoPublishDelaySeconds;
        }
        if ($this->autoResolve !== null) {
            $out['autoResolve'] = $this->autoResolve;
        }
        if ($this->availabilityThresholds !== null) {
            $out['availabilityThresholds'] = $this->availabilityThresholds->toArray();
        }
        if ($this->createdAt !== null) {
            $out['createdAt'] = $this->createdAt;
        }
        if ($this->customCss !== null) {
            $out['customCss'] = $this->customCss;
        }
        if ($this->customDomain !== null) {
            $out['customDomain'] = $this->customDomain;
        }
        if ($this->customDomainCertStatus !== null) {
            $out['customDomainCertStatus'] = $this->customDomainCertStatus;
        }
        if ($this->customDomainDegradedSince !== null) {
            $out['customDomainDegradedSince'] = $this->customDomainDegradedSince;
        }
        if ($this->customDomainLastCheck !== null) {
            $out['customDomainLastCheck'] = $this->customDomainLastCheck;
        }
        if ($this->customDomainRecords !== null) {
            $out['customDomainRecords'] = array_map(static fn(DnsRecord $x): array => $x->toArray(), $this->customDomainRecords);
        }
        if ($this->customDomainState !== null) {
            $out['customDomainState'] = $this->customDomainState;
        }
        if ($this->customDomainStatus !== null) {
            $out['customDomainStatus'] = $this->customDomainStatus;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->faviconUrl !== null) {
            $out['faviconUrl'] = $this->faviconUrl;
        }
        if ($this->hasKioskToken !== null) {
            $out['hasKioskToken'] = $this->hasKioskToken;
        }
        if ($this->hasPassword !== null) {
            $out['hasPassword'] = $this->hasPassword;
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
        if ($this->logoUrl !== null) {
            $out['logoUrl'] = $this->logoUrl;
        }
        if ($this->maintenance !== null) {
            $out['maintenance'] = $this->maintenance;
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
        if ($this->orgLogoUrl !== null) {
            $out['orgLogoUrl'] = $this->orgLogoUrl;
        }
        if ($this->orgName !== null) {
            $out['orgName'] = $this->orgName;
        }
        if ($this->overallAvailabilityPct !== null) {
            $out['overallAvailabilityPct'] = $this->overallAvailabilityPct;
        }
        if ($this->overallStatus !== null) {
            $out['overallStatus'] = $this->overallStatus;
        }
        if ($this->publishDegraded !== null) {
            $out['publishDegraded'] = $this->publishDegraded;
        }
        if ($this->recentUpdates !== null) {
            $out['recentUpdates'] = array_map(static fn(StatusUpdatePublic $x): array => $x->toArray(), $this->recentUpdates);
        }
        if ($this->refreshIntervalSeconds !== null) {
            $out['refreshIntervalSeconds'] = $this->refreshIntervalSeconds;
        }
        if ($this->sections !== null) {
            $out['sections'] = array_map(static fn(StatusPageSection $x): array => $x->toArray(), $this->sections);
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
        if ($this->statusCounts !== null) {
            $out['statusCounts'] = $this->statusCounts->toArray();
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }
        if ($this->upcomingMaintenance !== null) {
            $out['upcomingMaintenance'] = array_map(static fn(PublicMaintenance $x): array => $x->toArray(), $this->upcomingMaintenance);
        }
        if ($this->visibility !== null) {
            $out['visibility'] = $this->visibility;
        }
        if ($this->whiteLabelAllowed !== null) {
            $out['whiteLabelAllowed'] = $this->whiteLabelAllowed;
        }

        return array_merge($out, $this->unknownFields);
    }
}
