<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

/*
 * The server tests need SOLIDPING_URL (a SolidPing in test mode) and SOLIDPING_ORG (`test`).
 *
 * Test mode seeds the user test@test.com / test and a token whose value is `test`, but the API only
 * accepts personal access tokens prefixed `pat_` (or a JWT), so the seeded value cannot be used as
 * a bearer. When SOLIDPING_TOKEN is not given, log in as that user and create a personal access
 * token, like a developer would.
 */
(static function (): void {
    $url = getenv('SOLIDPING_URL');
    if (!is_string($url) || $url === '' || (is_string(getenv('SOLIDPING_TOKEN')) && getenv('SOLIDPING_TOKEN') !== '')) {
        return;
    }
    $org = getenv('SOLIDPING_ORG');
    $org = is_string($org) && $org !== '' ? $org : 'test';
    putenv('SOLIDPING_ORG=' . $org);

    $post = static function (string $path, array $body, ?string $bearer = null) use ($url): array {
        $handle = curl_init(rtrim($url, '/') . $path);
        $headers = ['Content-Type: application/json'];
        if ($bearer !== null) {
            $headers[] = 'Authorization: Bearer ' . $bearer;
        }
        curl_setopt_array($handle, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $raw = curl_exec($handle);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            throw new RuntimeException('cannot reach ' . $path . ' on ' . $url . ': ' . curl_error($handle));
        }

        return $decoded;
    };

    $login = $post('/api/v1/auth/login', ['org' => $org, 'email' => 'test@test.com', 'password' => 'test']);
    $access = $login['accessToken'] ?? null;
    if (!is_string($access)) {
        throw new RuntimeException('test login failed: is the server in test mode (SP_RUN_MODE=test)?');
    }
    $token = $post('/api/v1/orgs/' . rawurlencode($org) . '/tokens', ['name' => 'solidping-php tests'], $access)['token'] ?? null;
    if (!is_string($token)) {
        throw new RuntimeException('cannot create a personal access token on the test server');
    }
    putenv('SOLIDPING_TOKEN=' . $token);
})();
