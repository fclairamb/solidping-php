<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * A check as it appears on the list endpoint (GET /checks) — identical to Check except
 * lastResult is the slim LastResultListItem shape and scheduling is never present (detail-only,
 * see CheckScheduling).
 */
final class CheckListItem extends Model
{
    public const string PLACEMENT_AUTO = 'auto';
    public const string PLACEMENT_PINNED = 'pinned';
    public const string SAMPLE_STATE_OK = 'ok';
    public const string SAMPLE_STATE_PENDING = 'pending';
    public const string SAMPLE_STATE_UNAVAILABLE = 'unavailable';
    public const string STATUS_CREATED = 'created';
    public const string STATUS_DEGRADED = 'degraded';
    public const string STATUS_DOWN = 'down';
    public const string STATUS_STALE = 'stale';
    public const string STATUS_UNKNOWN = 'unknown';
    public const string STATUS_UP = 'up';
    public const string STATUS_VALIDATING = 'validating';
    public const string STATUS_WARNING = 'warning';
    public const string TRACEROUTE_ON_FAILURE_INHERIT = 'inherit';
    public const string TRACEROUTE_ON_FAILURE_OFF = 'off';
    public const string TRACEROUTE_ON_FAILURE_ON = 'on';
    public const string TYPE_A2S = 'a2s';
    public const string TYPE_BROWSER = 'browser';
    public const string TYPE_CLICKHOUSE = 'clickhouse';
    public const string TYPE_CRAWL = 'crawl';
    public const string TYPE_DNS = 'dns';
    public const string TYPE_DNSBL = 'dnsbl';
    public const string TYPE_DOCKER = 'docker';
    public const string TYPE_DOMAIN = 'domain';
    public const string TYPE_EMAIL = 'email';
    public const string TYPE_FREEBOX_LINE = 'freebox_line';
    public const string TYPE_FTP = 'ftp';
    public const string TYPE_GRPC = 'grpc';
    public const string TYPE_HEALTH = 'health';
    public const string TYPE_HEARTBEAT = 'heartbeat';
    public const string TYPE_HOST = 'host';
    public const string TYPE_HTTP = 'http';
    public const string TYPE_ICMP = 'icmp';
    public const string TYPE_IMAP = 'imap';
    public const string TYPE_JS = 'js';
    public const string TYPE_KAFKA = 'kafka';
    public const string TYPE_KUBERNETES = 'kubernetes';
    public const string TYPE_MINECRAFT = 'minecraft';
    public const string TYPE_MONGODB = 'mongodb';
    public const string TYPE_MQTT = 'mqtt';
    public const string TYPE_MQTT_LISTEN = 'mqtt-listen';
    public const string TYPE_MSSQL = 'mssql';
    public const string TYPE_MYSQL = 'mysql';
    public const string TYPE_NTP = 'ntp';
    public const string TYPE_ORACLE = 'oracle';
    public const string TYPE_POP3 = 'pop3';
    public const string TYPE_POSTGRESQL = 'postgresql';
    public const string TYPE_PRIVATE_LOCATION = 'private-location';
    public const string TYPE_PROMETHEUS = 'prometheus';
    public const string TYPE_RABBITMQ = 'rabbitmq';
    public const string TYPE_RDP = 'rdp';
    public const string TYPE_REDIS = 'redis';
    public const string TYPE_SFTP = 'sftp';
    public const string TYPE_SIP = 'sip';
    public const string TYPE_SLEEP = 'sleep';
    public const string TYPE_SMTP = 'smtp';
    public const string TYPE_SNMP = 'snmp';
    public const string TYPE_SOCKS5 = 'socks5';
    public const string TYPE_SSH = 'ssh';
    public const string TYPE_SSL = 'ssl';
    public const string TYPE_SYSTEMD = 'systemd';
    public const string TYPE_TCP = 'tcp';
    public const string TYPE_UDP = 'udp';
    public const string TYPE_VENDOR_STATUS = 'vendor-status';
    public const string TYPE_VNC = 'vnc';
    public const string TYPE_WEBSOCKET = 'websocket';

    /**
     * Whether the caller may edit the check: true for the user role and above, and for a viewer whose
     * team has the edit right on the check's group or one of its parents. Absent where the answer does
     * not depend on the caller (bulk and import responses).
     *
     * @var bool|null
     */
    public ?bool $canEdit = null;

    /**
     * Group this check belongs to, or null.
     *
     * @var string|null
     */
    public ?string $checkGroupUid = null;

    /**
     * Check-specific configuration; the fields accepted depend on `type`. HTTP checks additionally
     * accept `verifySsl` (boolean, default true — set false to skip TLS certificate verification),
     * `followRedirects` (boolean, default true — set false to stop at the first response instead of
     * following redirects), `redirectHostPolicy` (string, default "any" — "same-host" refuses any
     * followed redirect hop whose host differs from the previous hop's, failing the check instead of
     * following it; an unknown value is a VALIDATION_ERROR), `expectedFinalUrl` (string — absolute
     * http(s) URL the redirect chain must end on, compared after lowercasing scheme and host, dropping
     * default ports and the fragment, and making an empty path "/"; path and query are exact. A
     * mismatch fails the check with the actual URL in `final_url`. Rejected with `followRedirects:
     * false`, or with `redirectHostPolicy` "same-host" and a host different from `url`), `httpVersion`
     * (string, default "1.1" and omitted at default — "2" forces HTTP/2, h2 over TLS or h2c with
     * prior knowledge over http://; "3" forces HTTP/3 over QUIC with no TCP fallback; a response over
     * another version fails the check; any other value, and "3" on a check with `tunnelCheckUid`, is a
     * VALIDATION_ERROR; results record the negotiated protocol as `http_protocol` and the Alt-Svc
     * header as `alt_svc`), `headerAssertions` (assertion tree over response headers; a leaf's `path`
     * is the header name, operators eq, neq, contains, not_contains, regex, exists, not_exists) and
     * `capture_failure_response` (boolean, default false — when true a FAILING execution keeps what
     * the probe received: status line, redacted response headers and a 16 KiB-capped body, stored on
     * the incident it opens as `details.failureResponse`. Opt-in because a response body can contain
     * PII; never exposed on a status page) and `reuseConnections` (boolean, default false — when
     * true the probe keeps its connection open between executions instead of opening a fresh one,
     * after re-resolving the host; the connection is replaced at least every 10 minutes and after any
     * failed probe. Only for GET and HEAD, not with `unix_socket` or an SSH tunnel, and only with a
     * period of at most 90s). SSL checks accept `requirePostQuantum` (boolean, default false — when
     * true the result is `warning` instead of `up` if the TLS handshake does not negotiate a
     * post-quantum key exchange such as X25519MLKEM768; the output always reports `keyExchange` and
     * `postQuantum`) and `requirePostQuantumCertificate` (boolean, default false — same, when a
     * presented certificate is not signed with ML-DSA; no public CA issues such certificates yet). See
     * wiki/conventions/checker-config.md for the full per-type field reference.
     *
     * @var array<mixed>|null
     */
    public ?array $config = null;

    /**
     * @var string|null
     */
    public ?string $createdAt = null;

    /**
     * Whether degraded detection runs on this check. When false, degraded detection is not evaluated
     * for this check. New checks are on; every check that predates the feature is off. Turning it off
     * resolves the check's open degraded incident, if any.
     *
     * @var bool|null
     */
    public ?bool $degradedEnabled = null;

    /**
     * Degraded detection, failure rule: fires when this many of the last `degradedFailuresWindow`
     * countable probes failed. 0 = off. Always the RESOLVED value and never null: a check that never
     * configured degraded detection stores no value, and this reports the default the check is
     * actually running under.
     *
     * @var int|null
     */
    public ?int $degradedFailures = null;

    /**
     * Window of the failure rule, counted in countable probes (not seconds). Always the resolved
     * value, never null.
     *
     * @var int|null
     */
    public ?int $degradedFailuresWindow = null;

    /**
     * Degraded detection, slow rule: fires when this many of the last `degradedSlowWindow` successful
     * probes took longer than `slowThresholdMs`. 0 = off. Always the resolved value, never null.
     *
     * @var int|null
     */
    public ?int $degradedSlow = null;

    /**
     * Window of the slow rule, counted in countable probes. Always the resolved value, never null.
     *
     * @var int|null
     */
    public ?int $degradedSlowWindow = null;

    /**
     * Optional documentation describing what this check monitors
     *
     * @var string|null
     */
    public ?string $description = null;

    /**
     * When the check was last disabled. Omitted while it is enabled.
     *
     * @var string|null
     */
    public ?string $disabledAt = null;

    /**
     * What failQuorum resolves to for the check's current regions: how many of them must be failing,
     * for the confirmation period, before the check is down. Omitted for passive checks (no regions).
     *
     * @var int|null
     */
    public ?int $effectiveFailQuorum = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * Escalation policy assigned directly to this check. When null, the check inherits its group's
     * policy, then the org default, then none (resolved once at incident-open). Assigning a zero-step
     * policy is the "explicitly silent" convention.
     *
     * @var string|null
     */
    public ?string $escalationPolicyUid = null;

    /**
     * @var string|int|null
     */
    public string|int|null $failQuorum = null;

    /**
     * Each flap multiplies the required recovery time by this factor. 1 = off (constant recovery
     * period).
     *
     * @var int|null
     */
    public ?int $flapBackoffFactor = null;

    /**
     * Live adaptive-recovery (flapping) state — the effective, lazy-reset-aware counterpart of
     * flappingWindowSeconds / flapBackoffFactor / maxRecoveryMultiplier above. Omitted when the
     * flapping feature is off for this check, or when no flap state has accumulated (no outage yet, or
     * the rolling window has since lapsed).
     *
     * @var array<mixed>|null
     */
    public ?array $flapState = null;

    /**
     * Flapping (adaptive recovery) window. If a check flaps repeatedly within this rolling window, it
     * must stay stable progressively longer before each auto-resolve. 0 = adaptive recovery off
     * (constant recovery period).
     *
     * @var int|null
     */
    public ?int $flappingWindowSeconds = null;

    /**
     * Whether this check is internal (hidden from default listings). READ-ONLY: `internal` marks
     * server-created plumbing (worker self-stat checks) and is what exempts a check from `maxChecks`,
     * from the checks-per-minute demand figure and from the per-org execution rate limit. A create,
     * update, upsert or import that carries it is refused with a `VALIDATION_ERROR` naming the field.
     *
     * @var bool|null
     */
    public ?bool $internal = null;

    /**
     * Key-value pairs for organizing and filtering checks
     *
     * @var array<string, string>|null
     */
    public ?array $labels = null;

    /**
     * @var LastResultListItem|null
     */
    public ?LastResultListItem $lastResult = null;

    /**
     * Execution time of the newest REAL result (up, down, timeout, error, warning) across every region
     * — never a created, running or abandoned placeholder. Omitted for a check that never produced
     * one.
     *
     * @var string|null
     */
    public ?string $lastResultAt = null;

    /**
     * When the check's status last changed, and what it changed to (only included when
     * with=last_status_change). This is the *derived* check status — the same value as the `status`
     * field, which respects the confirmation and recovery periods and the flapping backoff — so a
     * single unconfirmed failed probe does not reset the timer. Absent for checks that have never
     * recorded a status transition: there is no fallback to the creation time and no fallback to the
     * raw probe history.
     *
     * @var array<mixed>|null
     */
    public ?array $lastStatusChange = null;

    /**
     * Cap on the adaptive recovery period: required recovery never exceeds this multiple of the base
     * recovery period (also hard-capped at 30 minutes).
     *
     * @var int|null
     */
    public ?int $maxRecoveryMultiplier = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * Interval duration (e.g., "00:01:00" for 1 minute)
     *
     * @var string|null
     */
    public ?string $period = null;

    /**
     * Placement intent. `pinned`: `regions` is an explicit list and never moves — if its region goes
     * dark the check goes `stale`. `auto`: the scheduler places the check on `regionCount` healthy
     * regions (candidates: the org default regions, then the system default regions, then every other
     * declared region, filtered by `regionPool` and the regions' capabilities) and moves it off a
     * region that goes dark. Private locations are pinned-only. Known values: pinned, auto.
     *
     * @var string|null
     */
    public ?string $placement = null;

    /**
     * Automatic placement only — how many regions run the check. Null for a pinned check.
     *
     * @var int|null
     */
    public ?int $regionCount = null;

    /**
     * Newest real result per region (only with with=region_freshness). Lists every region that
     * produced one inside the raw retention plus every configured region that did not.
     *
     * @var list<RegionFreshness>|null
     */
    public ?array $regionFreshness = null;

    /**
     * Automatic placement only — the cloud region slugs the scheduler may choose from. Absent or
     * empty: any cloud region.
     *
     * @var list<string>|null
     */
    public ?array $regionPool = null;

    /**
     * Optional inter-region scheduling offset (e.g., "00:00:20"). Every selected region runs the check
     * at the full period; this staggers their phases. Null uses the default of period ÷ region count.
     * Must satisfy 0 <= regionSpread < period.
     *
     * @var string|null
     */
    public ?string $regionSpread = null;

    /**
     * Detail responses only (GET of one check), recomputed on every read: why the check does not run
     * in some of its regions right now. Today `REGION_NO_PLUGIN`, a plugin-type check in a region
     * whose live workers did not load the plugin. Absent when there is none.
     *
     * @var list<ValidationErrorField>|null
     */
    public ?array $regionWarnings = null;

    /**
     * @var RegionalIssue|null
     */
    public ?RegionalIssue $regionalIssue = null;

    /**
     * Region slugs the check runs from. For a pinned check, the user's explicit list (never moved).
     * For an automatically placed check, the CURRENT placement, chosen by the scheduler and rewritten
     * when one of its regions goes dark (spec 2026-09-25-06). A private location is `@<slug>`.
     *
     * @var list<string>|null
     */
    public ?array $regions = null;

    /**
     * Re-notify the check's channels every this many seconds while an incident stays open and
     * unacknowledged (`incident.reminder`). `null` inherits the organization default, `0` turns
     * reminders off, otherwise 900 to 86400 (15 minutes to 24 hours). Any other value is a
     * `VALIDATION_ERROR`. Always present; `null` means the check inherits the organization default.
     *
     * @var int|null
     */
    public ?int $reminderIntervalSeconds = null;

    /**
     * True for a check the server seeded as a sample at first boot; omitted for an ordinary check.
     *
     * @var bool|null
     */
    public ?bool $sample = null;

    /**
     * Omitted for an ordinary check. `pending`: seeded, has not had a successful run on this server
     * yet; its failures open no incident and do not count in the organization's availability. `ok`:
     * has worked at least once, an ordinary check from then on. `unavailable`: never worked within 10
     * minutes of its first failure, so the server paused it (`enabled: false`) and recorded a
     * `check.sample_unavailable` event with the error. Known values: pending, ok, unavailable.
     *
     * @var string|null
     */
    public ?string $sampleState = null;

    /**
     * @var CheckScheduling|null
     */
    public ?CheckScheduling $scheduling = null;

    /**
     * Response time above which a successful probe counts as slow, in milliseconds. 0 = the slow rule
     * is off. There is no auto-baselining; around 2x the observed p95 is the usual starting point.
     *
     * @var int|null
     */
    public ?int $slowThresholdMs = null;

    /**
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * max(3 × period, 5 min) in seconds: how long the check may go without a real result before it
     * becomes `stale`.
     *
     * @var int|null
     */
    public ?int $staleThresholdSeconds = null;

    /**
     * The derived check status, which respects the confirmation and recovery periods: "validating" is
     * a failure seen but not yet confirmed, "warning" is up with something to report, and "stale" ("No
     * data") means the newest real result, across every region, is older than max(3 × period, 5 min)
     * — the check has stopped being measured, whatever the cause. Stale is neither up nor down: it
     * never opens, resolves or notifies an incident. Known values: created, up, down, validating,
     * degraded, warning, stale, unknown.
     *
     * @var string|null
     */
    public ?string $status = null;

    /**
     * When the check entered its current status. Omitted until the first transition.
     *
     * @var string|null
     */
    public ?string $statusChangedAt = null;

    /**
     * Derived, read-time-only host this check probes: the config's `host` field when present, else the
     * hostname parsed from `url`, else `target`; null when none apply (e.g. heartbeat/email passive
     * checks). Not stored — renaming a host in a check's config moves it to a different value on the
     * next read. Use `?sort=targetHost` on the list endpoint to order checks by it.
     *
     * @var string|null
     */
    public ?string $targetHost = null;

    /**
     * @var TemplateInfo|null
     */
    public ?TemplateInfo $template = null;

    /**
     * @var TemplateSourceInfo|null
     */
    public ?TemplateSourceInfo $templateSource = null;

    /**
     * Per-check path-trace policy. When a network-reachability failure (connect timeout, refusal, ICMP
     * loss, TLS handshake stall) opens or reopens an incident for this check, an MTR-style traceroute
     * is captured and attached. `inherit` defers to the organization default (itself on unless an
     * admin turned it off); `on` and `off` decide for this check. Application-level failures (HTTP
     * 5xx, keyword mismatch, certificate expiry) never trigger a trace, whatever this is set to. Known
     * values: inherit, on, off.
     *
     * @var string|null
     */
    public ?string $tracerouteOnFailure = null;

    /**
     * Check type. Built-in check types are enumerated. A deployment may also accept and return plugin
     * check types, always `x-` prefixed (e.g. `x-gopher`, spec 2026-10-17-05): they are not listed
     * because they depend on the server's plugin directory and on the organization's agents, so a
     * client must accept an unlisted `x-` value. Known values: http, tcp, icmp, dns, heartbeat, email,
     * domain, ssl, smtp, udp, ssh, pop3, imap, websocket, postgresql, ftp, sftp, js, mysql, redis,
     * mongodb, mssql, oracle, clickhouse, grpc, kafka, mqtt, mqtt-listen, a2s, minecraft, rabbitmq,
     * snmp, docker, systemd, host, browser, freebox_line, dnsbl, sip, kubernetes, ntp, rdp, vnc,
     * socks5, prometheus, private-location, crawl, health, vendor-status, sleep.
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

    /**
     * Advisory notes attached to a SUCCESSFUL create or update — the check was written and will run.
     * Today the only one is "you pinned `ipVersion: ipv6` in a region whose live workers report no
     * IPv6 egress". Absent on read paths.
     *
     * @var list<ValidationErrorField>|null
     */
    public ?array $warnings = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['canEdit'] ?? null;
        if (\is_bool($v)) {
            $m->canEdit = $v;
            unset($extra['canEdit']);
        }

        $v = $data['checkGroupUid'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupUid = $v;
            unset($extra['checkGroupUid']);
        }

        $v = $data['config'] ?? null;
        if (\is_array($v)) {
            $m->config = $v;
            unset($extra['config']);
        }

        $v = $data['createdAt'] ?? null;
        if (\is_string($v)) {
            $m->createdAt = $v;
            unset($extra['createdAt']);
        }

        $v = $data['degradedEnabled'] ?? null;
        if (\is_bool($v)) {
            $m->degradedEnabled = $v;
            unset($extra['degradedEnabled']);
        }

        $v = $data['degradedFailures'] ?? null;
        if (\is_int($v)) {
            $m->degradedFailures = $v;
            unset($extra['degradedFailures']);
        }

        $v = $data['degradedFailuresWindow'] ?? null;
        if (\is_int($v)) {
            $m->degradedFailuresWindow = $v;
            unset($extra['degradedFailuresWindow']);
        }

        $v = $data['degradedSlow'] ?? null;
        if (\is_int($v)) {
            $m->degradedSlow = $v;
            unset($extra['degradedSlow']);
        }

        $v = $data['degradedSlowWindow'] ?? null;
        if (\is_int($v)) {
            $m->degradedSlowWindow = $v;
            unset($extra['degradedSlowWindow']);
        }

        $v = $data['description'] ?? null;
        if (\is_string($v)) {
            $m->description = $v;
            unset($extra['description']);
        }

        $v = $data['disabledAt'] ?? null;
        if (\is_string($v)) {
            $m->disabledAt = $v;
            unset($extra['disabledAt']);
        }

        $v = $data['effectiveFailQuorum'] ?? null;
        if (\is_int($v)) {
            $m->effectiveFailQuorum = $v;
            unset($extra['effectiveFailQuorum']);
        }

        $v = $data['enabled'] ?? null;
        if (\is_bool($v)) {
            $m->enabled = $v;
            unset($extra['enabled']);
        }

        $v = $data['escalationPolicyUid'] ?? null;
        if (\is_string($v)) {
            $m->escalationPolicyUid = $v;
            unset($extra['escalationPolicyUid']);
        }

        $v = $data['failQuorum'] ?? null;
        if (\is_string($v) || \is_int($v)) {
            $m->failQuorum = $v;
            unset($extra['failQuorum']);
        }

        $v = $data['flapBackoffFactor'] ?? null;
        if (\is_int($v)) {
            $m->flapBackoffFactor = $v;
            unset($extra['flapBackoffFactor']);
        }

        $v = $data['flapState'] ?? null;
        if (\is_array($v)) {
            $m->flapState = $v;
            unset($extra['flapState']);
        }

        $v = $data['flappingWindowSeconds'] ?? null;
        if (\is_int($v)) {
            $m->flappingWindowSeconds = $v;
            unset($extra['flappingWindowSeconds']);
        }

        $v = $data['internal'] ?? null;
        if (\is_bool($v)) {
            $m->internal = $v;
            unset($extra['internal']);
        }

        $v = $data['labels'] ?? null;
        if (self::isMapOf($v, 'is_string')) {
            /** @var array<string, string> $v */
            $m->labels = $v;
            unset($extra['labels']);
        }

        $v = $data['lastResult'] ?? null;
        if (\is_array($v)) {
            $m->lastResult = LastResultListItem::fromArray($v);
            unset($extra['lastResult']);
        }

        $v = $data['lastResultAt'] ?? null;
        if (\is_string($v)) {
            $m->lastResultAt = $v;
            unset($extra['lastResultAt']);
        }

        $v = $data['lastStatusChange'] ?? null;
        if (\is_array($v)) {
            $m->lastStatusChange = $v;
            unset($extra['lastStatusChange']);
        }

        $v = $data['maxRecoveryMultiplier'] ?? null;
        if (\is_int($v)) {
            $m->maxRecoveryMultiplier = $v;
            unset($extra['maxRecoveryMultiplier']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['period'] ?? null;
        if (\is_string($v)) {
            $m->period = $v;
            unset($extra['period']);
        }

        $v = $data['placement'] ?? null;
        if (\is_string($v)) {
            $m->placement = $v;
            unset($extra['placement']);
        }

        $v = $data['regionCount'] ?? null;
        if (\is_int($v)) {
            $m->regionCount = $v;
            unset($extra['regionCount']);
        }

        $v = $data['regionFreshness'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->regionFreshness = array_map(static fn(array $x): RegionFreshness => RegionFreshness::fromArray($x), $v);
            unset($extra['regionFreshness']);
        }

        $v = $data['regionPool'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->regionPool = $v;
            unset($extra['regionPool']);
        }

        $v = $data['regionSpread'] ?? null;
        if (\is_string($v)) {
            $m->regionSpread = $v;
            unset($extra['regionSpread']);
        }

        $v = $data['regionWarnings'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->regionWarnings = array_map(static fn(array $x): ValidationErrorField => ValidationErrorField::fromArray($x), $v);
            unset($extra['regionWarnings']);
        }

        $v = $data['regionalIssue'] ?? null;
        if (\is_array($v)) {
            $m->regionalIssue = RegionalIssue::fromArray($v);
            unset($extra['regionalIssue']);
        }

        $v = $data['regions'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->regions = $v;
            unset($extra['regions']);
        }

        $v = $data['reminderIntervalSeconds'] ?? null;
        if (\is_int($v)) {
            $m->reminderIntervalSeconds = $v;
            unset($extra['reminderIntervalSeconds']);
        }

        $v = $data['sample'] ?? null;
        if (\is_bool($v)) {
            $m->sample = $v;
            unset($extra['sample']);
        }

        $v = $data['sampleState'] ?? null;
        if (\is_string($v)) {
            $m->sampleState = $v;
            unset($extra['sampleState']);
        }

        $v = $data['scheduling'] ?? null;
        if (\is_array($v)) {
            $m->scheduling = CheckScheduling::fromArray($v);
            unset($extra['scheduling']);
        }

        $v = $data['slowThresholdMs'] ?? null;
        if (\is_int($v)) {
            $m->slowThresholdMs = $v;
            unset($extra['slowThresholdMs']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['staleThresholdSeconds'] ?? null;
        if (\is_int($v)) {
            $m->staleThresholdSeconds = $v;
            unset($extra['staleThresholdSeconds']);
        }

        $v = $data['status'] ?? null;
        if (\is_string($v)) {
            $m->status = $v;
            unset($extra['status']);
        }

        $v = $data['statusChangedAt'] ?? null;
        if (\is_string($v)) {
            $m->statusChangedAt = $v;
            unset($extra['statusChangedAt']);
        }

        $v = $data['targetHost'] ?? null;
        if (\is_string($v)) {
            $m->targetHost = $v;
            unset($extra['targetHost']);
        }

        $v = $data['template'] ?? null;
        if (\is_array($v)) {
            $m->template = TemplateInfo::fromArray($v);
            unset($extra['template']);
        }

        $v = $data['templateSource'] ?? null;
        if (\is_array($v)) {
            $m->templateSource = TemplateSourceInfo::fromArray($v);
            unset($extra['templateSource']);
        }

        $v = $data['tracerouteOnFailure'] ?? null;
        if (\is_string($v)) {
            $m->tracerouteOnFailure = $v;
            unset($extra['tracerouteOnFailure']);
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

        $v = $data['warnings'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->warnings = array_map(static fn(array $x): ValidationErrorField => ValidationErrorField::fromArray($x), $v);
            unset($extra['warnings']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->canEdit !== null) {
            $out['canEdit'] = $this->canEdit;
        }
        if ($this->checkGroupUid !== null) {
            $out['checkGroupUid'] = $this->checkGroupUid;
        }
        if ($this->config !== null) {
            $out['config'] = $this->config;
        }
        if ($this->createdAt !== null) {
            $out['createdAt'] = $this->createdAt;
        }
        if ($this->degradedEnabled !== null) {
            $out['degradedEnabled'] = $this->degradedEnabled;
        }
        if ($this->degradedFailures !== null) {
            $out['degradedFailures'] = $this->degradedFailures;
        }
        if ($this->degradedFailuresWindow !== null) {
            $out['degradedFailuresWindow'] = $this->degradedFailuresWindow;
        }
        if ($this->degradedSlow !== null) {
            $out['degradedSlow'] = $this->degradedSlow;
        }
        if ($this->degradedSlowWindow !== null) {
            $out['degradedSlowWindow'] = $this->degradedSlowWindow;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->disabledAt !== null) {
            $out['disabledAt'] = $this->disabledAt;
        }
        if ($this->effectiveFailQuorum !== null) {
            $out['effectiveFailQuorum'] = $this->effectiveFailQuorum;
        }
        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->escalationPolicyUid !== null) {
            $out['escalationPolicyUid'] = $this->escalationPolicyUid;
        }
        if ($this->failQuorum !== null) {
            $out['failQuorum'] = $this->failQuorum;
        }
        if ($this->flapBackoffFactor !== null) {
            $out['flapBackoffFactor'] = $this->flapBackoffFactor;
        }
        if ($this->flapState !== null) {
            $out['flapState'] = $this->flapState;
        }
        if ($this->flappingWindowSeconds !== null) {
            $out['flappingWindowSeconds'] = $this->flappingWindowSeconds;
        }
        if ($this->internal !== null) {
            $out['internal'] = $this->internal;
        }
        if ($this->labels !== null) {
            $out['labels'] = $this->labels;
        }
        if ($this->lastResult !== null) {
            $out['lastResult'] = $this->lastResult->toArray();
        }
        if ($this->lastResultAt !== null) {
            $out['lastResultAt'] = $this->lastResultAt;
        }
        if ($this->lastStatusChange !== null) {
            $out['lastStatusChange'] = $this->lastStatusChange;
        }
        if ($this->maxRecoveryMultiplier !== null) {
            $out['maxRecoveryMultiplier'] = $this->maxRecoveryMultiplier;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->period !== null) {
            $out['period'] = $this->period;
        }
        if ($this->placement !== null) {
            $out['placement'] = $this->placement;
        }
        if ($this->regionCount !== null) {
            $out['regionCount'] = $this->regionCount;
        }
        if ($this->regionFreshness !== null) {
            $out['regionFreshness'] = array_map(static fn(RegionFreshness $x): array => $x->toArray(), $this->regionFreshness);
        }
        if ($this->regionPool !== null) {
            $out['regionPool'] = $this->regionPool;
        }
        if ($this->regionSpread !== null) {
            $out['regionSpread'] = $this->regionSpread;
        }
        if ($this->regionWarnings !== null) {
            $out['regionWarnings'] = array_map(static fn(ValidationErrorField $x): array => $x->toArray(), $this->regionWarnings);
        }
        if ($this->regionalIssue !== null) {
            $out['regionalIssue'] = $this->regionalIssue->toArray();
        }
        if ($this->regions !== null) {
            $out['regions'] = $this->regions;
        }
        if ($this->reminderIntervalSeconds !== null) {
            $out['reminderIntervalSeconds'] = $this->reminderIntervalSeconds;
        }
        if ($this->sample !== null) {
            $out['sample'] = $this->sample;
        }
        if ($this->sampleState !== null) {
            $out['sampleState'] = $this->sampleState;
        }
        if ($this->scheduling !== null) {
            $out['scheduling'] = $this->scheduling->toArray();
        }
        if ($this->slowThresholdMs !== null) {
            $out['slowThresholdMs'] = $this->slowThresholdMs;
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->staleThresholdSeconds !== null) {
            $out['staleThresholdSeconds'] = $this->staleThresholdSeconds;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status;
        }
        if ($this->statusChangedAt !== null) {
            $out['statusChangedAt'] = $this->statusChangedAt;
        }
        if ($this->targetHost !== null) {
            $out['targetHost'] = $this->targetHost;
        }
        if ($this->template !== null) {
            $out['template'] = $this->template->toArray();
        }
        if ($this->templateSource !== null) {
            $out['templateSource'] = $this->templateSource->toArray();
        }
        if ($this->tracerouteOnFailure !== null) {
            $out['tracerouteOnFailure'] = $this->tracerouteOnFailure;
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
        if ($this->warnings !== null) {
            $out['warnings'] = array_map(static fn(ValidationErrorField $x): array => $x->toArray(), $this->warnings);
        }

        return array_merge($out, $this->unknownFields);
    }
}
