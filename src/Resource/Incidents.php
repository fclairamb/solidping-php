<?php

declare(strict_types=1);

namespace SolidPing\Resource;

use SolidPing\Generated\Model\IncidentDetail;
use SolidPing\Generated\Shapes;

/**
 * The incidents of the organization. They are opened and resolved by the checks: this resource
 * lists them and acts on them.
 *
 * @phpstan-import-type ListIncidentsParams from Shapes
 * @phpstan-import-type AcknowledgeIncidentParams from Shapes
 * @phpstan-import-type SnoozeIncidentParams from Shapes
 * @phpstan-import-type ResolveIncidentParams from Shapes
 */
final class Incidents extends AbstractResource
{
    /**
     * Lists every incident, following the pages lazily: no request is made until iterated.
     *
     * @param ListIncidentsParams $params API query parameters, same names
     *
     * @return \Generator<int, IncidentDetail>
     */
    public function list(array $params = []): \Generator
    {
        return $this->iterate('listIncidents', IncidentDetail::class, $params);
    }

    /** @throws \SolidPing\Exception\NotFoundException */
    public function get(string $id): IncidentDetail
    {
        return $this->call('getIncident', IncidentDetail::class, ['uid' => $id]);
    }

    /** @param AcknowledgeIncidentParams $params */
    public function acknowledge(string $id, array $params = []): IncidentDetail
    {
        return $this->call('acknowledgeIncident', IncidentDetail::class, ['uid' => $id], $params);
    }

    public function unacknowledge(string $id): IncidentDetail
    {
        return $this->call('unacknowledgeIncident', IncidentDetail::class, ['uid' => $id]);
    }

    /** @param SnoozeIncidentParams $params an absolute `until`, or a relative `duration` such as "1h" */
    public function snooze(string $id, array $params): IncidentDetail
    {
        return $this->call('snoozeIncident', IncidentDetail::class, ['uid' => $id], $params);
    }

    public function unsnooze(string $id): IncidentDetail
    {
        return $this->call('unsnoozeIncident', IncidentDetail::class, ['uid' => $id]);
    }

    /** @param ResolveIncidentParams $params */
    public function resolve(string $id, array $params = []): IncidentDetail
    {
        return $this->call('resolveIncident', IncidentDetail::class, ['uid' => $id], $params);
    }
}
