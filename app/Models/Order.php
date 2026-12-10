<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use Throwable;

class Order {
    /**
     * Создаёт заказ с позициями в одной транзакции.
     * @param array<int, array{product: array, qty: int}> $items
     */
    public static function createWithItems(string $name, string $phone, ?string $comment, array $items): int {
        $pdo = Database::pdo();
        $total = 0.0;
        foreach ($items as $item) $total += (float)$item['product']['price'] * (int)$item['qty'];

        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare("INSERT INTO orders (customer_name, phone, comment, total) VALUES (?, ?, ?, ?)");
            $ins->execute([$name, $phone, $comment, $total]);
            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, qty, price) VALUES (?, ?, ?, ?, ?)"
            );
            foreach ($items as $item) {
                $p = $item['product'];
                $itemStmt->execute([$orderId, (int)$p['id'], $p['name'], (int)$item['qty'], (float)$p['price']]);
            }
            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function filtered(string $status, string $q): array {
        $where = [];
        $params = [];
        if ($status !== '') { $where[] = "status = ?"; $params[] = $status; }
        if ($q !== '') {
            $where[] = "(lower_ru(customer_name) LIKE ? OR phone LIKE ?)";
            $params[] = '%' . mb_strtolower($q) . '%';
            $params[] = '%' . $q . '%';
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $stmt = Database::pdo()->prepare("SELECT * FROM orders" . $whereSql . " ORDER BY created_at DESC");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> позиции заказа */
    public static function items(int $orderId): array {
        $stmt = Database::pdo()->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): void {
        Database::pdo()->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);
    }

    public static function stats(): array {
        $pdo = Database::pdo();
        return [
            'newOrders' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn(),
            'revenue' => (float)($pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?: 0),
            'recent' => $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll(),
        ];
    }
}
