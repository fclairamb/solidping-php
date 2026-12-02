<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Display identity of whoever performed an incident action, for the surfaces that must name a
 * human rather than a UUID.
 */
final class IncidentActor extends Model
{
    public const string VIA_AUTO = 'auto';
    public const string VIA_DISCORD = 'discord';
    public const string VIA_EMAIL = 'email';
    public const string VIA_MANUAL = 'manual';
    public const string VIA_PHONE = 'phone';
    public const string VIA_SLACK = 'slack';
    public const string VIA_TELEGRAM = 'telegram';
    public const string VIA_WEB = 'web';

    /**
     * Human label to render — the SolidPing user's name or email, or the chat username / email
     * address / phone number recorded on the event. Never empty; falls back to `Unknown` when nothing
     * is recoverable.
     *
     * @var string|null
     */
    public ?string $name = null;

    /**
     * SolidPing user the action is credited to. Absent for chat and phone actors with no platform
     * account.
     *
     * @var string|null
     */
    public ?string $userUid = null;

    /**
     * Channel the action came from. Absent for actions recorded before the channel was captured. Known
     * values: web, slack, discord, telegram, email, phone, manual, auto.
     *
     * @var string|null
     */
    public ?string $via = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['userUid'] ?? null;
        if (\is_string($v)) {
            $m->userUid = $v;
            unset($extra['userUid']);
        }

        $v = $data['via'] ?? null;
        if (\is_string($v)) {
            $m->via = $v;
            unset($extra['via']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->userUid !== null) {
            $out['userUid'] = $this->userUid;
        }
        if ($this->via !== null) {
            $out['via'] = $this->via;
        }

        return array_merge($out, $this->unknownFields);
    }
}
