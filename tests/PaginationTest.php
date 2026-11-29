<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;

/** The cursor walk, with a fake transport: a page always carries a cursor, even the last one. */
final class PaginationTest extends TestCase
{
    /** @return array<string, mixed> */
    private static function page(array $uids, string $cursor): array
    {
        return ['data' => array_map(static fn(string $u): array => ['uid' => $u], $uids), 'pagination' => ['cursor' => $cursor, 'size' => 2]];
    }

    /** @return list<string> */
    private static function uids(\Generator $items): array
    {
        $out = [];
        foreach ($items as $item) {
            $out[] = (string) $item->uid;
        }

        return $out;
    }

    public function testFollowsTheCursorAndStopsOnAnEmptyPage(): void
    {
        $t = new FakeTransport([
            FakeTransport::json(200, self::page(['a', 'b'], 'c1')),
            FakeTransport::json(200, self::page(['c', 'd'], 'c2')),
            FakeTransport::json(200, self::page([], 'c2')),
        ]);

        $uids = self::uids($t->client()->incidents->list(['size' => 2]));

        self::assertSame(['a', 'b', 'c', 'd'], $uids);
        self::assertCount(3, $t->requests);
        self::assertStringContainsString('cursor=c1', $t->requests[1]['url']);
        self::assertStringContainsString('cursor=c2', $t->requests[2]['url']);
    }

    public function testStopsOnAPageShorterThanTheSize(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, self::page(['a', 'b'], 'c1')), FakeTransport::json(200, self::page(['c'], 'c2'))]);

        self::assertSame(['a', 'b', 'c'], self::uids($t->client()->incidents->list(['size' => 2])));
        self::assertCount(2, $t->requests);
    }

    public function testStopsOnACursorThatDoesNotMove(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, self::page(['a'], 'same')), FakeTransport::json(200, self::page(['b'], 'same'))]);

        self::assertSame(['a', 'b'], self::uids($t->client()->incidents->list()));
        self::assertCount(2, $t->requests);
    }

    public function testIsLazy(): void
    {
        $t = new FakeTransport();
        $items = $t->client()->incidents->list();

        self::assertCount(0, $t->requests);
        unset($items);
    }

    public function testAnUnpaginatedListIsOneRequest(): void
    {
        $t = new FakeTransport([FakeTransport::json(200, ['data' => [['uid' => 'a'], ['uid' => 'b']]]), FakeTransport::json(200, ['data' => [['uid' => 'z']]])]);

        self::assertSame(['a', 'b'], self::uids($t->client()->checks->list()));
        self::assertCount(1, $t->requests);
    }
}
