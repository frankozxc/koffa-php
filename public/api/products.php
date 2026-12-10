<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';

header('Content-Type: application/json; charset=utf-8');

$category = trim((string)($_GET['cat'] ?? ''));
$queryText = trim((string)($_GET['q'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'default');
$maxPriceRaw = trim((string)($_GET['max_price'] ?? ''));
$maxPrice = ($maxPriceRaw !== '' && is_numeric($maxPriceRaw) && (float)$maxPriceRaw > 0) ? (float)$maxPriceRaw : null;

$pdo = db();
$categories = $pdo->query("SELECT DISTINCT category FROM products WHERE is_active = 1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

$sql = "SELECT * FROM products WHERE is_active = 1";
$params = [];
if ($category !== '') { $sql .= " AND category = ?"; $params[] = $category; }
if ($queryText !== '') {
    $sql .= " AND (lower_ru(name) LIKE ? OR lower_ru(description) LIKE ?)";
    $like = '%' . mb_strtolower($queryText) . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($maxPrice !== null) { $sql .= " AND price <= ?"; $params[] = $maxPrice; }

$sortWhitelist = [
    'default' => 'category ASC, name ASC',
    'price_asc' => 'price ASC',
    'price_desc' => 'price DESC',
    'name' => 'name ASC',
    'new' => 'created_at DESC',
];
if (!isset($sortWhitelist[$sort])) $sort = 'default';
$sql .= " ORDER BY " . $sortWhitelist[$sort];

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

foreach ($products as &$p) {
    $p['id'] = (int)$p['id'];
    $p['price'] = (float)$p['price'];
    $p['is_active'] = (int)$p['is_active'];
}
unset($p);

echo json_encode(['products' => $products, 'categories' => $categories, 'total' => count($products)], JSON_UNESCAPED_UNICODE);
