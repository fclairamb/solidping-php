<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;
use SolidPing\Exception\ApiException;
use SolidPing\Exception\ConflictException;
use SolidPing\Exception\ConnectionException;
use SolidPing\Exception\RateLimitException;
use SolidPing\Exception\TimeoutException;
use SolidPing\Http\Response;

/** The retry policy, with a fake transport: no server involved. */
final class RetryTest extends TestCase
{
    public function test503ThenOkIsRetried(): void
    {
        $t = new FakeTransport([FakeTransport::json(503, ['title' => 'down', 'code' => 'INTERNAL_ERROR']), FakeTransport::json(200, ['data' => []])]);

        $result = $t->client()->request('GET', '/api/v1/orgs/{org}/checks');

        self::assertSame(['data' => []], $result);
        self::assertCount(2, $t->requests);
        self::assertCount(1, $t->sleeps);
        self::assertSame('http://sp.test/api/v1/orgs/acme/checks', $t->requests[0]['url']);
    }

    public function testPostOn503IsNotRetried(): void
    {
        $t = new FakeTransport([FakeTransport::json(503, ['title' => 'down', 'code' => 'INTERNAL_ERROR']), FakeTransport::json(200, [])]);

        try {
            $t->client()->request('POST', '/api/v1/orgs/{org}/checks', ['config' => []]);
            self::fail('expected an ApiException');
        } catch (ApiException $e) {
            self::assertSame(503, $e->status);
            self::assertSame('INTERNAL_ERROR', $e->errorCode);
        }
        self::assertCount(1, $t->requests);
    }

    public function testPostOnConnectionErrorIsNotRetried(): void
    {
        $t = new FakeTransport([new ConnectionException('reset')]);

        $this->expectException(ConnectionException::class);
        try {
            $t->client()->request('POST', '/x', []);
        } finally {
            self::assertCount(1, $t->requests);
        }
    }

    public function testPostOn429IsRetriedAndWaitsForRetryAfter(): void
    {
        $t = new FakeTransport([FakeTransport::json(429, ['title' => 'slow down', 'code' => 'RATE_LIMITED'], ['retry-after' => '2']), FakeTransport::json(201, ['uid' => 'u'])]);

        $result = $t->client()->request('POST', '/x', []);

        self::assertSame(['uid' => 'u'], $result);
        self::assertSame([2.0], $t->sleeps);
    }

    public function testRetryAfterIsCapped(): void
    {
        $t = new FakeTransport([FakeTransport::json(429, [], ['retry-after' => '3600']), FakeTransport::json(200, [])]);

        $t->client()->request('GET', '/x');

        self::assertSame([60.0], $t->sleeps);
    }

    public function testRateLimitAfterTheRetriesIsARateLimitException(): void
    {
        $t = new FakeTransport(array_fill(0, 3, FakeTransport::json(429, ['title' => 'slow', 'code' => 'RATE_LIMITED'], ['retry-after' => '1'])));

        try {
            $t->client()->request('GET', '/x');
            self::fail('expected a RateLimitException');
        } catch (RateLimitException $e) {
            self::assertSame(429, $e->status);
            self::assertSame(1.0, $e->retryAfter);
        }
        self::assertCount(3, $t->requests, '1 call and 2 retries');
    }

    public function testMaxRetriesZeroMakesOneCall(): void
    {
        $t = new FakeTransport([FakeTransport::json(503, []), FakeTransport::json(200, [])]);

        $this->expectException(ApiException::class);
        try {
            $t->client(['max_retries' => 0])->request('GET', '/x');
        } finally {
            self::assertCount(1, $t->requests);
            self::assertSame([], $t->sleeps);
        }
    }

    public function testConnectionErrorAfterTheRetries(): void
    {
        $t = new FakeTransport(array_fill(0, 3, new ConnectionException('refused')));

        try {
            $t->client()->request('GET', '/x');
            self::fail('expected a ConnectionException');
        } catch (ConnectionException $e) {
            self::assertNotInstanceOf(TimeoutException::class, $e);
        }
        self::assertCount(3, $t->requests);
        self::assertCount(2, $t->sleeps);
    }

    public function testTimeout(): void
    {
        $t = new FakeTransport(array_fill(0, 3, new TimeoutException('slow')));

        $this->expectException(TimeoutException::class);
        $t->client(['timeout' => 1.5])->request('GET', '/x');
    }

    public function testTimeoutOptionIsPassedToTheTransport(): void
    {
        $t = new FakeTransport();
        $t->client(['timeout' => 1.5])->request('GET', '/x');
        (new FakeTransport())->client()->request('GET', '/x');

        self::assertSame(1.5, $t->requests[0]['timeout']);
    }

    public function testDefaultTimeoutIs30Seconds(): void
    {
        $t = new FakeTransport();
        $t->client()->request('GET', '/x');

        self::assertSame(30.0, $t->requests[0]['timeout']);
    }

    public function testUnknownErrorCodeStillMapsByStatus(): void
    {
        $t = new FakeTransport([FakeTransport::json(409, ['title' => 'Conflict', 'code' => 'SOME_FUTURE_CODE', 'detail' => 'already there'])]);

        try {
            $t->client()->request('PUT', '/x', []);
            self::fail('expected a ConflictException');
        } catch (ConflictException $e) {
            self::assertSame('SOME_FUTURE_CODE', $e->errorCode);
            self::assertSame('already there', $e->getMessage());
        }
    }

    public function testNonJsonErrorBody(): void
    {
        $t = new FakeTransport([new Response(502, [], '<html>bad gateway</html>')]);

        try {
            $t->client(['max_retries' => 0])->request('GET', '/x');
            self::fail('expected an ApiException');
        } catch (ApiException $e) {
            self::assertSame(502, $e->status);
            self::assertNull($e->errorCode);
        }
    }

    public function testEmptyAnswerIsNull(): void
    {
        $t = new FakeTransport([new Response(204)]);

        self::assertNull($t->client()->request('DELETE', '/x'));
    }

    public function testQueryIsEncodedAndNullsAreDropped(): void
    {
        $t = new FakeTransport();
        $t->client()->request('GET', '/x', null, ['status' => 'down', 'a b' => 'c&d', 'skip' => null, 'flag' => true]);

        self::assertSame('http://sp.test/x?status=down&a%20b=c%26d&flag=true', $t->requests[0]['url']);
    }
}
