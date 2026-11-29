<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;
use SolidPing\Client;

final class UserAgentTest extends TestCase
{
    public function testUserAgentAndHeaders(): void
    {
        $t = new FakeTransport();
        $t->client()->request('GET', '/x');

        $headers = $t->requests[0]['headers'];
        self::assertSame('solidping-php/' . Client::VERSION, $headers['User-Agent']);
        self::assertSame('Bearer secret-token', $headers['Authorization']);
        self::assertSame('application/json', $headers['Accept']);
    }

    public function testJsonBodyIsSentWithItsContentType(): void
    {
        $t = new FakeTransport();
        $t->client()->request('POST', '/x', ['a' => 1]);

        self::assertSame('{"a":1}', $t->requests[0]['body']);
        self::assertSame('application/json', $t->requests[0]['headers']['Content-Type']);
    }
}
