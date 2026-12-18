<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Per-page display customization. Typed rather than a free-form map; unknown keys are rejected on
 * write (VALIDATION_ERROR).
 */
final class StatusPageSettings extends Model
{
    /**
     * @var AvailabilitySettings|null
     */
    public ?AvailabilitySettings $availability = null;

    /**
     * @var PastIncidentsSettings|null
     */
    public ?PastIncidentsSettings $pastIncidents = null;

    /**
     * @var RecentUpdatesSettings|null
     */
    public ?RecentUpdatesSettings $recentUpdates = null;

    /**
     * @var SubscriptionsSettings|null
     */
    public ?SubscriptionsSettings $subscriptions = null;

    /**
     * @var ThemeSettings|null
     */
    public ?ThemeSettings $theme = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['availability'] ?? null;
        if (\is_array($v)) {
            $m->availability = AvailabilitySettings::fromArray($v);
            unset($extra['availability']);
        }

        $v = $data['pastIncidents'] ?? null;
        if (\is_array($v)) {
            $m->pastIncidents = PastIncidentsSettings::fromArray($v);
            unset($extra['pastIncidents']);
        }

        $v = $data['recentUpdates'] ?? null;
        if (\is_array($v)) {
            $m->recentUpdates = RecentUpdatesSettings::fromArray($v);
            unset($extra['recentUpdates']);
        }

        $v = $data['subscriptions'] ?? null;
        if (\is_array($v)) {
            $m->subscriptions = SubscriptionsSettings::fromArray($v);
            unset($extra['subscriptions']);
        }

        $v = $data['theme'] ?? null;
        if (\is_array($v)) {
            $m->theme = ThemeSettings::fromArray($v);
            unset($extra['theme']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->availability !== null) {
            $out['availability'] = $this->availability->toArray();
        }
        if ($this->pastIncidents !== null) {
            $out['pastIncidents'] = $this->pastIncidents->toArray();
        }
        if ($this->recentUpdates !== null) {
            $out['recentUpdates'] = $this->recentUpdates->toArray();
        }
        if ($this->subscriptions !== null) {
            $out['subscriptions'] = $this->subscriptions->toArray();
        }
        if ($this->theme !== null) {
            $out['theme'] = $this->theme->toArray();
        }

        return array_merge($out, $this->unknownFields);
    }
}
