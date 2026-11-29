<?php

declare(strict_types=1);

namespace SolidPing\Resource;

use SolidPing\Generated\Model\MaintenanceWindow;
use SolidPing\Generated\Shapes;

/**
 * The maintenance windows of the organization.
 *
 * @phpstan-import-type ListMaintenanceWindowsParams from Shapes
 * @phpstan-import-type CreateMaintenanceWindowParams from Shapes
 * @phpstan-import-type UpdateMaintenanceWindowParams from Shapes
 */
final class MaintenanceWindows extends AbstractResource
{
    /**
     * Lists every maintenance window, following the pages lazily: no request is made until iterated.
     *
     * @param ListMaintenanceWindowsParams $params API query parameters, same names
     *
     * @return \Generator<int, MaintenanceWindow>
     */
    public function list(array $params = []): \Generator
    {
        return $this->iterate('listMaintenanceWindows', MaintenanceWindow::class, $params);
    }

    /** @throws \SolidPing\Exception\NotFoundException */
    public function get(string $id): MaintenanceWindow
    {
        return $this->call('getMaintenanceWindow', MaintenanceWindow::class, ['uid' => $id]);
    }

    /**
     * @param CreateMaintenanceWindowParams $params API body fields, same names
     */
    public function create(array $params): MaintenanceWindow
    {
        return $this->call('createMaintenanceWindow', MaintenanceWindow::class, [], $params);
    }

    /**
     * @param UpdateMaintenanceWindowParams $params API body fields, same names
     */
    public function update(string $id, array $params): MaintenanceWindow
    {
        return $this->call('updateMaintenanceWindow', MaintenanceWindow::class, ['uid' => $id], $params);
    }

    public function delete(string $id): void
    {
        $this->callVoid('deleteMaintenanceWindow', ['uid' => $id]);
    }
}
