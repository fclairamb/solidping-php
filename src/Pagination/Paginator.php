<?php

declare(strict_types=1);

namespace SolidPing\Pagination;

use SolidPing\Client;
use SolidPing\Model;

/**
 * Walks the pages of a list endpoint and yields the items, one by one.
 *
 * The cursor is opaque: it is passed back verbatim. A page always carries a cursor, even the last
 * one, so the walk stops on an empty page, on a page shorter than the requested `size`, or on a
 * cursor that does not move, never on a missing cursor alone. An endpoint that is not paginated
 * is one request.
 *
 * @internal
 */
final class Paginator
{
    /**
     * @template T of Model
     *
     * @param class-string<T> $itemClass
     * @param array<string, mixed> $params
     *
     * @return \Generator<int, T>
     */
    public static function iterate(Client $client, string $operation, string $itemClass, array $params): \Generator
    {
        $paginated = $client->isPaginated($operation);
        $query = $params;

        while (true) {
            $page = $client->operation($operation, [], $query);
            $rows = [];
            $pagination = [];
            if (\is_array($page)) {
                $rows = \is_array($page['data'] ?? null) ? $page['data'] : [];
                $pagination = \is_array($page['pagination'] ?? null) ? $page['pagination'] : [];
            }

            foreach ($rows as $row) {
                if (\is_array($row)) {
                    yield $itemClass::fromArray($row);
                }
            }

            if (!$paginated || $rows === []) {
                return;
            }
            $size = $query['size'] ?? null;
            if (is_numeric($size) && \count($rows) < (int) $size) {
                return;
            }
            $cursor = $pagination['cursor'] ?? null;
            if (!\is_string($cursor) || $cursor === '' || $cursor === ($query['cursor'] ?? null)) {
                return;
            }
            $query['cursor'] = $cursor;
        }
    }
}
