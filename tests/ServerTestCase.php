<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;
use SolidPing\Client;

/** Base of the tests that run against a SolidPing server in test mode. */
abstract class ServerTestCase extends TestCase
{
    protected Client $sp;

    protected function setUp(): void
    {
        $url = getenv('SOLIDPING_URL');
        if (!\is_string($url) || $url === '') {
            self::markTestSkipped('SOLIDPING_URL is not set: start a test-mode server (make test-server) and run make test.');
        }
        $this->sp = new Client(['max_retries' => 0, 'timeout' => 20]);
    }

    protected static function unique(string $prefix): string
    {
        return $prefix . '-' . bin2hex(random_bytes(4));
    }
}
