<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;
use SolidPing\Client;

final class ClientTest extends TestCase
{
    /** @var array<string, string|false> */
    private array $env = [];

    protected function setUp(): void
    {
        foreach (['SOLIDPING_URL', 'SOLIDPING_ORG', 'SOLIDPING_TOKEN'] as $name) {
            $this->env[$name] = getenv($name);
            putenv($name);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->env as $name => $value) {
            putenv($value === false ? $name : $name . '=' . $value);
        }
    }

    public function testMissingOrgThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('organization');
        new Client(['token' => 't']);
    }

    public function testMissingTokenThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('token');
        new Client(['org' => 'acme']);
    }

    public function testEnvironmentFallbackAndDefaultUrl(): void
    {
        putenv('SOLIDPING_ORG=acme');
        putenv('SOLIDPING_TOKEN=tok');
        $t = new FakeTransport();
        new Client(['transport' => $t])->request('GET', '/x');

        self::assertSame('https://solidping.io/x', $t->requests[0]['url']);

        putenv('SOLIDPING_URL=https://solidping.acme.com/');
        $t = new FakeTransport();
        new Client(['transport' => $t])->request('GET', '/x');

        self::assertSame('https://solidping.acme.com/x', $t->requests[0]['url']);
    }

    public function testResourcesAreAttributes(): void
    {
        $sp = (new FakeTransport())->client();

        self::assertInstanceOf(\SolidPing\Resource\Checks::class, $sp->checks);
        self::assertInstanceOf(\SolidPing\Resource\Incidents::class, $sp->incidents);
        self::assertInstanceOf(\SolidPing\Resource\StatusPages::class, $sp->statusPages);
        self::assertInstanceOf(\SolidPing\Resource\MaintenanceWindows::class, $sp->maintenanceWindows);
        self::assertInstanceOf(\SolidPing\Resource\Channels::class, $sp->channels);
    }

    public function testEveryOperationOfTheTableExists(): void
    {
        $sp = (new FakeTransport())->client();

        foreach (['listChecks', 'getCheck', 'runCheckNow', 'resolveIncident', 'listChannels'] as $id) {
            self::assertArrayHasKey($id, \SolidPing\Generated\Operations::TABLE);
        }
        $this->expectException(\LogicException::class);
        $sp->operation('doesNotExist');
    }
}
