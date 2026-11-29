<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use SolidPing\Exception\NotFoundException;
use SolidPing\Generated\Model\Check;
use SolidPing\Generated\Model\IncidentDetail;

final class ResourcesTest extends ServerTestCase
{
    public function testChecksRoundTrip(): void
    {
        $name = self::unique('sdk-check');
        $check = $this->sp->checks->create(['name' => $name, 'config' => ['url' => 'https://acme.com/health']]);
        self::assertSame($name, $check->name);
        self::assertNotNull($check->uid);
        self::assertNotNull($check->slug);

        try {
            self::assertSame($check->uid, $this->sp->checks->get($check->uid)->uid);
            self::assertSame($check->uid, $this->sp->checks->get($check->slug)->uid, 'a slug is accepted where a uid is');

            $updated = $this->sp->checks->update($check->uid, ['description' => 'from the SDK']);
            self::assertSame('from the SDK', $updated->description);

            $uids = [];
            foreach ($this->sp->checks->list() as $listed) {
                $uids[] = $listed->uid;
            }
            self::assertContains($check->uid, $uids);
        } finally {
            $this->sp->checks->delete((string) $check->uid);
        }

        $this->expectException(NotFoundException::class);
        $this->sp->checks->get((string) $check->uid);
    }

    public function testChecksRunNow(): void
    {
        $check = $this->sp->checks->create(['name' => self::unique('sdk-run'), 'config' => ['url' => 'https://acme.com']]);

        try {
            $result = $this->sp->checks->runNow((string) $check->uid);
            self::assertNotNull($result->requestedAt);
            self::assertNotEmpty($result->regions);
        } finally {
            $this->sp->checks->delete((string) $check->uid);
        }
    }

    public function testChecksListFilters(): void
    {
        foreach ($this->sp->checks->list(['status' => 'down']) as $check) {
            self::assertSame('down', $check->status);
        }
        self::assertTrue(true);
    }

    public function testStatusPagesRoundTrip(): void
    {
        $slug = self::unique('sdk-page');
        $page = $this->sp->statusPages->create(['name' => 'SDK page', 'slug' => $slug]);
        self::assertSame($slug, $page->slug);

        try {
            self::assertSame($page->uid, $this->sp->statusPages->get((string) $page->uid)->uid);
            self::assertSame('Renamed', $this->sp->statusPages->update((string) $page->uid, ['name' => 'Renamed'])->name);
            $slugs = [];
            foreach ($this->sp->statusPages->list() as $listed) {
                $slugs[] = $listed->slug;
            }
            self::assertContains($slug, $slugs);
            self::assertContains('test-status-page', $slugs, 'the seeded page is listed too');
        } finally {
            $this->sp->statusPages->delete((string) $page->uid);
        }

        $this->expectException(NotFoundException::class);
        $this->sp->statusPages->get((string) $page->uid);
    }

    public function testMaintenanceWindowsRoundTrip(): void
    {
        $window = $this->sp->maintenanceWindows->create([
            'title' => 'SDK window',
            'startAt' => '2030-01-01T00:00:00Z',
            'endAt' => '2030-01-01T01:00:00Z',
        ]);

        try {
            self::assertSame('SDK window', $this->sp->maintenanceWindows->get((string) $window->uid)->title);
            self::assertSame('Renamed', $this->sp->maintenanceWindows->update((string) $window->uid, ['title' => 'Renamed'])->title);
            $uids = [];
            foreach ($this->sp->maintenanceWindows->list() as $listed) {
                $uids[] = $listed->uid;
            }
            self::assertContains($window->uid, $uids);
        } finally {
            $this->sp->maintenanceWindows->delete((string) $window->uid);
        }

        $this->expectException(NotFoundException::class);
        $this->sp->maintenanceWindows->get((string) $window->uid);
    }

    public function testChannelsRoundTrip(): void
    {
        $name = self::unique('sdk-channel');
        $channel = $this->sp->channels->create(['type' => 'webhook', 'name' => $name, 'settings' => ['url' => 'https://acme.com/hook']]);
        self::assertSame('webhook', $channel->type);

        try {
            self::assertSame($name, $this->sp->channels->get((string) $channel->uid)->name);
            self::assertSame('renamed', $this->sp->channels->update((string) $channel->uid, ['name' => 'renamed'])->name);
            $uids = [];
            foreach ($this->sp->channels->list() as $listed) {
                $uids[] = $listed->uid;
            }
            self::assertContains($channel->uid, $uids);
        } finally {
            $this->sp->channels->delete((string) $channel->uid);
        }

        $this->expectException(NotFoundException::class);
        $this->sp->channels->get((string) $channel->uid);
    }

    public function testIncidentsListCrossesPagesAndStopsOnTheLastOne(): void
    {
        $checks = $this->failingChecks(3);

        try {
            $all = [];
            foreach ($this->sp->incidents->list(['size' => 100]) as $incident) {
                $all[] = $incident->uid;
            }
            if (\count($all) < 3) {
                self::markTestSkipped('the failing checks produced fewer than 3 incidents in time: cannot cross two pages');
            }

            $paged = [];
            foreach ($this->sp->incidents->list(['size' => 2]) as $incident) {
                self::assertInstanceOf(IncidentDetail::class, $incident);
                $paged[] = $incident->uid;
            }

            self::assertSame($all, $paged);
            self::assertSame($paged, array_values(array_unique($paged)), 'no incident is returned twice');
        } finally {
            $this->deleteChecks($checks);
        }
    }

    public function testIncidentActions(): void
    {
        $checks = $this->failingChecks(1);

        try {
            $uid = null;
            foreach ($this->sp->incidents->list(['state' => 'active']) as $incident) {
                $uid = (string) $incident->uid;
                break;
            }
            if ($uid === null) {
                self::markTestSkipped('the failing check produced no active incident in time');
            }

            $acked = $this->sp->incidents->acknowledge($uid, ['note' => 'sdk']);
            self::assertNotNull($acked->acknowledgedAt);
            self::assertNull($this->sp->incidents->unacknowledge($uid)->acknowledgedAt);

            $this->sp->incidents->snooze($uid, ['duration' => '1h']);
            $this->sp->incidents->unsnooze($uid);

            self::assertSame($uid, $this->sp->incidents->get($uid)->uid);
            self::assertSame('resolved', $this->sp->incidents->resolve($uid, ['note' => 'sdk'])->state);
        } finally {
            $this->deleteChecks($checks);
        }
    }

    public function testResultsAreTypedModels(): void
    {
        $check = $this->sp->checks->create(['name' => self::unique('sdk-model'), 'config' => ['url' => 'https://acme.com']]);

        try {
            self::assertInstanceOf(Check::class, $check);
            self::assertSame($check->uid, $check->toArray()['uid']);
            self::assertSame(['url' => 'https://acme.com'], $check->config);
        } finally {
            $this->sp->checks->delete((string) $check->uid);
        }
    }
}
