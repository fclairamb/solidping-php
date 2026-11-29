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

    /**
     * Creates $count checks on an unroutable URL with a short period, runs them now and waits (bounded)
     * until the server has at least $count active incidents. Returns the check uids (to delete).
     *
     * @return list<string>
     */
    protected function failingChecks(int $count, int $timeoutSeconds = 90): array
    {
        $uids = [];
        for ($i = 0; $i < $count; ++$i) {
            $check = $this->sp->checks->create([
                'name' => self::unique('sdk-fail'),
                'period' => '00:00:10',
                'config' => ['url' => 'http://127.0.0.1:9/down'],
            ]);
            $uids[] = (string) $check->uid;
            try {
                $this->sp->checks->runNow((string) $check->uid);
            } catch (\Throwable) {
                // the periodic run will do it
            }
        }

        $deadline = time() + $timeoutSeconds;
        do {
            $active = 0;
            foreach ($this->sp->incidents->list(['state' => 'active']) as $_) {
                ++$active;
            }
            if ($active >= $count) {
                return $uids;
            }
            sleep(2);
        } while (time() < $deadline);

        return $uids;
    }

    /** @param list<string> $uids */
    protected function deleteChecks(array $uids): void
    {
        foreach ($uids as $uid) {
            try {
                $this->sp->checks->delete($uid);
            } catch (\Throwable) {
            }
        }
    }
}
