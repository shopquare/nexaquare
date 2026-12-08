<?php

declare(strict_types=1);

namespace Core;

use PDO;

abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';

    protected function db(): PDO
    {
        return Database::connection();
    }

    public function findAll(string $where = '1=1', array $params = [], string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE {$where} ORDER BY {$orderBy}";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int|string $id): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findBy(string $column, mixed $value): ?array
    {
        $col = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
        $stmt = $this->db()->prepare("SELECT * FROM `{$this->table}` WHERE `{$col}` = ? LIMIT 1");
        $stmt->execute([$value]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $cols = array_keys($data);
        $colSql = implode(', ', array_map(static fn(string $c): string => "`{$c}`", $cols));
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $stmt = $this->db()->prepare("INSERT INTO `{$this->table}` ({$colSql}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));
        return (int) $this->db()->lastInsertId();
    }

    public function update(int|string $id, array $data): bool
    {
        $sets = implode(', ', array_map(static fn(string $c): string => "`{$c}` = ?", array_keys($data)));
        $stmt = $this->db()->prepare("UPDATE `{$this->table}` SET {$sets} WHERE `{$this->primaryKey}` = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete(int|string $id): bool
    {
        $stmt = $this->db()->prepare("DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?");
        return $stmt->execute([$id]);
    }

    public function count(string $where = '1=1', array $params = []): int
    {
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM `{$this->table}` WHERE {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function paginate(int $page = 1, int $perPage = 15, string $where = '1=1', array $params = [], string $orderBy = 'id DESC'): array
    {
        $page = max(1, $page);
        $total = $this->count($where, $params);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        $stmt = $this->db()->prepare("SELECT * FROM `{$this->table}` WHERE {$where} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}");
        $stmt->execute($params);
        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }
}
