<?php

declare(strict_types=1);

namespace App\Middleware;

final class RateLimiter
{
    public static function allow(string $ip, string $route, int $maxPerMinute = 10): bool
    {
        $dir = CACHE_PATH . '/ratelimit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $key = sha1($ip . '|' . $route);
        $file = $dir . '/' . $key . '.json';
        $now = time();
        $windowStart = $now - 60;

        $hits = [];
        if (is_file($file)) {
            $decoded = json_decode((string) @file_get_contents($file), true);
            if (is_array($decoded)) {
                $hits = array_values(array_filter($decoded, static fn($ts): bool => is_int($ts) && $ts >= $windowStart));
            }
        }

        if (count($hits) >= $maxPerMinute) {
            return false;
        }

        $hits[] = $now;
        @file_put_contents($file, json_encode($hits), LOCK_EX);
        return true;
    }
}
