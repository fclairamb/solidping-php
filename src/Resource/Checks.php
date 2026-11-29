<?php

declare(strict_types=1);

namespace SolidPing\Resource;

use SolidPing\Generated\Model\Check;
use SolidPing\Generated\Model\CheckListItem;
use SolidPing\Generated\Model\RunNowResponse;
use SolidPing\Generated\Shapes;

/**
 * The checks of the organization.
 *
 * @phpstan-import-type ListChecksParams from Shapes
 * @phpstan-import-type CreateCheckParams from Shapes
 * @phpstan-import-type UpdateCheckParams from Shapes
 */
final class Checks extends AbstractResource
{
    /**
     * Lists every check, following the pages lazily: no request is made until iterated.
     *
     * @param ListChecksParams $params API query parameters, same names
     *
     * @return \Generator<int, CheckListItem>
     */
    public function list(array $params = []): \Generator
    {
        return $this->iterate('listChecks', CheckListItem::class, $params);
    }

    /** @throws \SolidPing\Exception\NotFoundException */
    public function get(string $id): Check
    {
        return $this->call('getCheck', Check::class, ['checkUid' => $id]);
    }

    /**
     * @param CreateCheckParams $params API body fields, same names
     */
    public function create(array $params): Check
    {
        return $this->call('createCheck', Check::class, [], $params);
    }

    /**
     * @param UpdateCheckParams $params API body fields, same names
     */
    public function update(string $id, array $params): Check
    {
        return $this->call('updateCheck', Check::class, ['checkUid' => $id], $params);
    }

    public function delete(string $id): void
    {
        $this->callVoid('deleteCheck', ['checkUid' => $id]);
    }

    /** Runs the check once, now, in every region. */
    public function runNow(string $id): RunNowResponse
    {
        return $this->call('runCheckNow', RunNowResponse::class, ['checkUid' => $id]);
    }
}
