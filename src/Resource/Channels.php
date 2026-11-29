<?php

declare(strict_types=1);

namespace SolidPing\Resource;

use SolidPing\Generated\Model\Channel;
use SolidPing\Generated\Shapes;

/**
 * The notification channels of the organization.
 *
 * @phpstan-import-type ListChannelsParams from Shapes
 * @phpstan-import-type CreateChannelParams from Shapes
 * @phpstan-import-type UpdateChannelParams from Shapes
 */
final class Channels extends AbstractResource
{
    /**
     * Lists every notification channel, following the pages lazily: no request is made until iterated.
     *
     * @param ListChannelsParams $params API query parameters, same names
     *
     * @return \Generator<int, Channel>
     */
    public function list(array $params = []): \Generator
    {
        return $this->iterate('listChannels', Channel::class, $params);
    }

    /** @throws \SolidPing\Exception\NotFoundException */
    public function get(string $id): Channel
    {
        return $this->call('getChannel', Channel::class, ['uid' => $id]);
    }

    /**
     * @param CreateChannelParams $params API body fields, same names
     */
    public function create(array $params): Channel
    {
        return $this->call('createChannel', Channel::class, [], $params);
    }

    /**
     * @param UpdateChannelParams $params API body fields, same names
     */
    public function update(string $id, array $params): Channel
    {
        return $this->call('updateChannel', Channel::class, ['uid' => $id], $params);
    }

    public function delete(string $id): void
    {
        $this->callVoid('deleteChannel', ['uid' => $id]);
    }
}
