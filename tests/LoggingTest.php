<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;

final class LoggingTest extends TestCase
{
    protected function tearDown(): void
    {
        putenv('SOLIDPING_LOG');
    }

    public function testDebugLogsTheRequestLineAndNeverTheToken(): void
    {
        putenv('SOLIDPING_LOG=debug');
        $file = tempnam(sys_get_temp_dir(), 'sp-log');
        self::assertIsString($file);
        $previous = ini_set('error_log', $file);

        try {
            $t = new FakeTransport([FakeTransport::json(503, []), FakeTransport::json(200, [])]);
            $t->client()->request('GET', '/api/v1/orgs/{org}/checks', null, ['status' => 'down']);
        } finally {
            ini_set('error_log', (string) $previous);
        }
        $log = (string) file_get_contents($file);
        unlink($file);

        self::assertStringContainsString('GET /api/v1/orgs/acme/checks?status=down -> 503', $log);
        self::assertStringContainsString('-> 200', $log);
        self::assertStringContainsString('attempt 2', $log);
        self::assertStringNotContainsString('secret-token', $log);
        self::assertStringNotContainsString('Authorization', $log);
    }

    public function testNothingIsLoggedByDefault(): void
    {
        putenv('SOLIDPING_LOG');
        $file = tempnam(sys_get_temp_dir(), 'sp-log');
        self::assertIsString($file);
        $previous = ini_set('error_log', $file);

        try {
            (new FakeTransport())->client()->request('GET', '/x');
        } finally {
            ini_set('error_log', (string) $previous);
        }
        $log = (string) file_get_contents($file);
        unlink($file);

        self::assertSame('', $log);
    }

    public function testLoggerOptionReceivesTheLines(): void
    {
        $lines = [];
        (new FakeTransport())->client(['logger' => static function (string $line) use (&$lines): void {
            $lines[] = $line;
        }])->request('GET', '/x');

        self::assertCount(1, $lines);
        self::assertStringContainsString('GET /x -> 200', $lines[0]);
    }

    public function testPsr3StyleLoggerObject(): void
    {
        $logger = new class {
            /** @var list<string> */
            public array $lines = [];

            public function debug(string $message): void
            {
                $this->lines[] = $message;
            }
        };
        (new FakeTransport())->client(['logger' => $logger])->request('GET', '/x');

        self::assertCount(1, $logger->lines);
    }
}
