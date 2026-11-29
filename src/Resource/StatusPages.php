<?php

declare(strict_types=1);

namespace SolidPing\Resource;

use SolidPing\Generated\Model\StatusPage;
use SolidPing\Generated\Shapes;

/**
 * The status pages of the organization.
 *
 * @phpstan-import-type ListStatusPagesParams from Shapes
 * @phpstan-import-type CreateStatusPageParams from Shapes
 * @phpstan-import-type UpdateStatusPageParams from Shapes
 */
final class StatusPages extends AbstractResource
{
    /**
     * Lists every status page, following the pages lazily: no request is made until iterated.
     *
     * @param ListStatusPagesParams $params API query parameters, same names
     *
     * @return \Generator<int, StatusPage>
     */
    public function list(array $params = []): \Generator
    {
        return $this->iterate('listStatusPages', StatusPage::class, $params);
    }

    /** @throws \SolidPing\Exception\NotFoundException */
    public function get(string $id): StatusPage
    {
        return $this->call('getStatusPage', StatusPage::class, ['statusPageUid' => $id]);
    }

    /**
     * @param CreateStatusPageParams $params API body fields, same names
     */
    public function create(array $params): StatusPage
    {
        return $this->call('createStatusPage', StatusPage::class, [], $params);
    }

    /**
     * @param UpdateStatusPageParams $params API body fields, same names
     */
    public function update(string $id, array $params): StatusPage
    {
        return $this->call('updateStatusPage', StatusPage::class, ['statusPageUid' => $id], $params);
    }

    public function delete(string $id): void
    {
        $this->callVoid('deleteStatusPage', ['statusPageUid' => $id]);
    }
}
