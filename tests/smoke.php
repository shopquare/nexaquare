<?php

declare(strict_types=1);

$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
$cookieFile = sys_get_temp_dir() . '/nexaquare_ci_cookies_' . getmypid() . '.txt';

function http_call(string $url, string $method = 'GET', array $data = [], array $headers = [], string $cookieFile = ''): array
{
    $ch = curl_init($url);
    $hdrs = $headers;
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_COOKIEJAR => $cookieFile,
        CURLOPT_COOKIEFILE => $cookieFile,
    ]);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    if ($hdrs !== []) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $hdrs);
    }
    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, $body];
}

// Fallback if curl extension is unavailable
if (!function_exists('curl_init')) {
    fwrite(STDERR, "ext-curl is required for smoke tests.\n");
    exit(1);
}

$routes = [
    '/', '/products', '/services', '/why-us', '/customers',
    '/about-us', '/careers', '/blogs', '/blogs/why-agencies-choose-silent-partners',
    '/contact-us', '/customer-cabinet',
];

$csrf = '';
foreach ($routes as $r) {
    [$code, $body] = http_call($base . $r, 'GET', [], [], $cookieFile);
    if ($code !== 200) {
        fwrite(STDERR, "FAIL: GET {$r} returned HTTP {$code}\n");
        exit(1);
    }
    if (str_contains($body, 'Fatal error') || str_contains($body, 'Parse error')) {
        fwrite(STDERR, "FAIL: PHP error detected on {$r}\n");
        exit(1);
    }
    if ($r === '/' && preg_match('/<meta name="csrf-token" content="([^"]+)"/', $body, $m)) {
        $csrf = $m[1];
    }
}

if ($csrf === '') {
    fwrite(STDERR, "FAIL: Missing CSRF meta token on /\n");
    exit(1);
}

// Public JSON APIs
foreach (['/api/services', '/api/blogs'] as $api) {
    [$code, $body] = http_call($base . $api, 'GET', [], [], $cookieFile);
    $json = json_decode($body, true);
    if ($code !== 200 || empty($json['success'])) {
        fwrite(STDERR, "FAIL: GET {$api} returned {$code}\n");
        exit(1);
    }
}

// CSRF rejection check
[$code] = http_call($base . '/api/quotes', 'POST', ['name' => 'CI', 'email' => 'ci@nexaquare.com', 'service' => 'Web'], [], $cookieFile);
if ($code !== 403) {
    fwrite(STDERR, "FAIL: POST /api/quotes without CSRF expected 403, got {$code}\n");
    exit(1);
}

// Valid quote submission
[$code, $body] = http_call(
    $base . '/api/quotes',
    'POST',
    ['name' => 'CI Tester', 'email' => 'ci@nexaquare.com', 'service' => 'EduQuare', 'details' => 'CI smoke test'],
    ['X-CSRF-TOKEN: ' . $csrf],
    $cookieFile
);
$json = json_decode($body, true);
if ($code !== 201 || empty($json['success'])) {
    fwrite(STDERR, "FAIL: POST /api/quotes with CSRF returned {$code}: {$body}\n");
    exit(1);
}

// Admin login & protected route check
[$code] = http_call($base . '/api/auth/login', 'POST', ['email' => 'admin@nexaquare.com', 'password' => 'wrong'], ['X-CSRF-TOKEN: ' . $csrf], $cookieFile);
if ($code !== 401) {
    fwrite(STDERR, "FAIL: Invalid login expected 401, got {$code}\n");
    exit(1);
}

[$code, $body] = http_call($base . '/api/auth/login', 'POST', ['email' => 'admin@nexaquare.com', 'password' => 'Admin@123'], ['X-CSRF-TOKEN: ' . $csrf], $cookieFile);
$json = json_decode($body, true);
if ($code !== 200 || empty($json['success'])) {
    fwrite(STDERR, "FAIL: Admin login returned {$code}: {$body}\n");
    exit(1);
}

[$code] = http_call($base . '/admin', 'GET', [], [], $cookieFile);
if ($code !== 200) {
    fwrite(STDERR, "FAIL: GET /admin returned {$code}\n");
    exit(1);
}

@unlink($cookieFile);
echo "ALL SMOKE TESTS PASSED (" . count($routes) . " routes, APIs, CSRF, and Admin auth).\n";
