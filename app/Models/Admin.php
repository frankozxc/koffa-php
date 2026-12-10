<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Admin {
    public static function findByEmail(string $email): ?array {
        $stmt = Database::pdo()->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Создаёт первого администратора из окружения, если таблица пустая. */
    public static function ensureExists(): void {
        $pdo = Database::pdo();
        $count = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        if ($count > 0) return;
        $email = getenv('ADMIN_EMAIL') ?: 'admin@demo.ru';
        $password = getenv('ADMIN_PASSWORD') ?: 'admin123';
        $stmt = $pdo->prepare("INSERT INTO admins (email, password_hash) VALUES (?, ?)");
        $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
    }
}
