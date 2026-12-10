<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Message {
    public static function create(string $name, string $phone, string $message): void {
        Database::pdo()->prepare(
            "INSERT INTO messages (name, phone, message) VALUES (?, ?, ?)"
        )->execute([$name, $phone, $message]);
    }
}
