<?php

declare(strict_types=1);

namespace App\Services;

final class CacheService
{
    public static function remember(string $key, int $ttlSeconds, callable $callback): mixed
    {
        if (!is_dir(CACHE_PATH)) {
            @mkdir(CACHE_PATH, 0755, true);
        }
        $file = CACHE_PATH . '/' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $key) . '.cache.json';
        if (is_file($file)) {
            $payload = json_decode((string) @file_get_contents($file), true);
            if (is_array($payload) && ($payload['expires'] ?? 0) > time()) {
                return $payload['data'];
            }
        }
        $data = $callback();
        @file_put_contents($file, json_encode(['expires' => time() + $ttlSeconds, 'data' => $data]), LOCK_EX);
        return $data;
    }

    public static function forget(string $key): void
    {
        $file = CACHE_PATH . '/' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $key) . '.cache.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }
}
