<?php
require_once __DIR__ . '/Database.php';

class User {
    public static function findByName(string $name): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE name = ? LIMIT 1');
        $stmt->execute([$name]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $role = 'client'): int {
        $stmt = Database::pdo()->prepare('INSERT INTO users (name, role) VALUES (?, ?)');
        $stmt->execute([$name, $role]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function findOrCreateClient(string $name): array {
        $existing = self::findByName($name);
        if ($existing) return $existing;
        $id = self::create($name, 'client');
        return ['id' => $id, 'name' => $name, 'role' => 'client'];
    }

    public static function countClients(): int {
        return (int) Database::pdo()->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();
    }
}
