<?php
declare(strict_types=1);

/**
 * Совместимость для легаси-страниц: подключение и сид-админ — в Core/Models.
 */
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Models/Admin.php';

function db(): PDO {
    return \App\Core\Database::pdo();
}

function ensureAdmin(): void {
    \App\Models\Admin::ensureExists();
}
