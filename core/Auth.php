<?php

declare(strict_types=1);

namespace Core;

final class Auth
{
    private static ?array $cachedUser = null;

    public static function attempt(string $email, string $password): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.email = ? AND u.status = ? LIMIT 1'
        );
        $stmt->execute([strtolower(trim($email)), 'active']);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            Logger::security('Failed login attempt', ['email' => $email, 'ip' => $_SERVER['REMOTE_ADDR'] ?? '']);
            return false;
        }

        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $upd->execute([$newHash, $user['id']]);
        }

        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);

        Session::regenerate();
        Session::set('user_id', (int) $user['id']);
        self::$cachedUser = $user;

        Logger::info('User logged in', ['user_id' => $user['id'], 'role' => $user['role_slug']]);
        return true;
    }

    public static function user(): ?array
    {
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }
        $id = Session::get('user_id');
        if (!$id) {
            return null;
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT u.id, u.role_id, u.name, u.email, u.avatar, u.status, u.last_login_at, r.slug AS role_slug, r.name AS role_name
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.id = ? AND u.status = ? LIMIT 1'
        );
        $stmt->execute([(int) $id, 'active']);
        $user = $stmt->fetch();
        self::$cachedUser = $user ?: null;
        return self::$cachedUser;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $u = self::user();
        return $u !== null && in_array($u['role_slug'], ['super_admin', 'admin', 'editor'], true);
    }

    public static function hasPermission(string $permission): bool
    {
        $u = self::user();
        if (!$u) {
            return false;
        }
        $map = require CONFIG_PATH . '/permissions.php';
        $perms = $map[$u['role_slug']] ?? [];
        return in_array('*', $perms, true) || in_array($permission, $perms, true);
    }

    public static function logout(): void
    {
        self::$cachedUser = null;
        Session::destroy();
    }
}
