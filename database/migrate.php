<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/constants.php';
$dbConfig = require CONFIG_PATH . '/database.php';

try {
    $dsnServer = sprintf('mysql:host=%s;port=%d;charset=%s', $dbConfig['host'], $dbConfig['port'], $dbConfig['charset']);
    $pdo = new PDO($dsnServer, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
    $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $dbConfig['database']);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");

    $migrationFiles = glob(__DIR__ . '/migrations/*.sql') ?: [];
    sort($migrationFiles);

    foreach ($migrationFiles as $file) {
        $name = basename($file);
        $exists = false;
        try {
            $stmt = $pdo->prepare('SELECT 1 FROM migrations WHERE migration = ?');
            $stmt->execute([$name]);
            $exists = (bool) $stmt->fetchColumn();
        } catch (Throwable) {
            $exists = false;
        }
        if ($exists) {
            echo "Skipped migration: {$name}\n";
            continue;
        }
        $sql = file_get_contents($file);
        $pdo->exec($sql);
        $ins = $pdo->prepare('INSERT INTO migrations (migration) VALUES (?)');
        $ins->execute([$name]);
        echo "Applied migration: {$name}\n";
    }

    if (in_array('--seed', $argv ?? [], true)) {
        require __DIR__ . '/seeds/seed.php';
        run_seed($pdo);
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Migration failed: ' . $e->getMessage() . "\n");
    exit(1);
}
