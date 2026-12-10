<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Product {
    /** @return string[] */
    public static function categories(): array {
        return Database::pdo()
            ->query("SELECT DISTINCT category FROM products WHERE is_active = 1 ORDER BY category")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Активные товары каталога с серверными фильтрами и сортировкой.
     * @return array<int, array<string, mixed>>
     */
    public static function search(?string $category, ?string $q, string $sort, ?float $maxPrice): array {
        $sql = "SELECT * FROM products WHERE is_active = 1";
        $params = [];
        if ($category !== null && $category !== '') {
            $sql .= " AND category = ?";
            $params[] = $category;
        }
        if ($q !== null && $q !== '') {
            $sql .= " AND (lower_ru(name) LIKE ? OR lower_ru(description) LIKE ?)";
            $like = '%' . mb_strtolower($q) . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if ($maxPrice !== null) {
            $sql .= " AND price <= ?";
            $params[] = $maxPrice;
        }

        $whitelist = [
            'default' => 'category ASC, name ASC',
            'price_asc' => 'price ASC',
            'price_desc' => 'price DESC',
            'name' => 'name ASC',
            'new' => 'created_at DESC',
        ];
        $sql .= " ORDER BY " . ($whitelist[$sort] ?? $whitelist['default']);

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function findActiveByIds(array $ids): array {
        if (!$ids) return [];
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::pdo()->prepare("SELECT * FROM products WHERE id IN ({$in}) AND is_active = 1");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @return array{items: array, total: int, totalPages: int, page: int} */
    public static function paginated(string $q, string $cat, string $status, int $page, int $perPage): array {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = "(lower_ru(name) LIKE ? OR lower_ru(description) LIKE ?)";
            $like = '%' . mb_strtolower($q) . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if ($cat !== '') { $where[] = "category = ?"; $params[] = $cat; }
        if ($status === 'active') $where[] = "is_active = 1";
        if ($status === 'inactive') $where[] = "is_active = 0";
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $pdo = Database::pdo();
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products" . $whereSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->prepare("SELECT * FROM products" . $whereSql . " ORDER BY category, name LIMIT ? OFFSET ?");
        $bindIndex = 1;
        foreach ($params as $value) $stmt->bindValue($bindIndex++, $value);
        $stmt->bindValue($bindIndex++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($bindIndex, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total, 'totalPages' => $totalPages, 'page' => $page];
    }

    /** @return string[] все категории (включая скрытые товары) — для фильтров админки */
    public static function allCategories(): array {
        return Database::pdo()->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function create(array $data): void {
        Database::pdo()->prepare(
            "INSERT INTO products (name, description, price, category, emoji, image_url, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)"
        )->execute($data);
    }

    public static function update(int $id, array $data): void {
        $data[] = $id;
        Database::pdo()->prepare(
            "UPDATE products SET name=?, description=?, price=?, category=?, emoji=?, image_url=?, is_active=? WHERE id=?"
        )->execute($data);
    }

    public static function delete(int $id): void {
        Database::pdo()->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    }

    public static function toggleActive(int $id): void {
        Database::pdo()->prepare("UPDATE products SET is_active = 1 - is_active WHERE id = ?")->execute([$id]);
    }

    public static function counts(): array {
        $pdo = Database::pdo();
        return [
            'total' => (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
            'active' => (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn(),
        ];
    }
}
