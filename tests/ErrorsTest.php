<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use SolidPing\Client;
use SolidPing\Exception\ApiException;
use SolidPing\Exception\AuthenticationException;
use SolidPing\Exception\NotFoundException;
use SolidPing\Exception\SolidPingException;
use SolidPing\Exception\ValidationException;

final class ErrorsTest extends ServerTestCase
{
    public function testBadTokenIsAnAuthenticationException(): void
    {
        $sp = new Client(['token' => 'pat_nope', 'max_retries' => 0]);

        try {
            $sp->checks->get('anything');
            self::fail('expected an AuthenticationException');
        } catch (AuthenticationException $e) {
            self::assertSame(401, $e->status);
            self::assertSame('INVALID_TOKEN', $e->errorCode);
            self::assertInstanceOf(ApiException::class, $e);
            self::assertInstanceOf(SolidPingException::class, $e);
        }
    }

    public function testNotFound(): void
    {
        try {
            $this->sp->checks->get('missing');
            self::fail('expected a NotFoundException');
        } catch (NotFoundException $e) {
            self::assertSame(404, $e->status);
            self::assertNotNull($e->errorCode);
            self::assertNotSame('', $e->title);
            self::assertSame($e->detail ?? $e->title, $e->getMessage());
        }
    }

    public function testInvalidBodyIsAValidationException(): void
    {
        try {
            $this->sp->checks->create(['name' => 'no config']);
            self::fail('expected a ValidationException');
        } catch (ValidationException $e) {
            self::assertContains($e->status, [400, 422]);
            self::assertSame('VALIDATION_ERROR', $e->errorCode);
            self::assertSame('config', $e->fields[0]['name'] ?? null);
        }
    }

    public function testConnectionRefused(): void
    {
        $sp = new Client(['url' => 'http://127.0.0.1:9', 'token' => 'x', 'max_retries' => 0, 'timeout' => 5]);

        $this->expectException(\SolidPing\Exception\ConnectionException::class);
        $sp->checks->get('x');
    }
}
