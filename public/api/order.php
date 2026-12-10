<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';

header('Content-Type: application/json; charset=utf-8');

function jsonError(int $status, string $message): void {
    http_response_code($status);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') jsonError(405, 'Метод не поддерживается');

$body = json_decode((string)file_get_contents('php://input'), true) ?: [];
$name = trim((string)($body['name'] ?? ''));
$phone = trim((string)($body['phone'] ?? ''));
$comment = trim((string)($body['comment'] ?? ''));
$itemsInput = $body['items'] ?? [];

if ($name === '') jsonError(400, 'Укажите имя.');
if ($phone === '') jsonError(400, 'Укажите телефон.');
if (!is_array($itemsInput) || !$itemsInput) jsonError(400, 'Корзина пустая.');

$cart = [];
foreach ($itemsInput as $item) {
    $id = (int)($item['id'] ?? 0);
    $qty = (int)($item['qty'] ?? 0);
    if ($id > 0 && $qty > 0) $cart[$id] = ($cart[$id] ?? 0) + $qty;
}
if (!$cart) jsonError(400, 'Некорректная корзина.');

$pdo = db();
$ids = array_keys($cart);
$in = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ({$in}) AND is_active = 1");
$stmt->execute($ids);
$rows = $stmt->fetchAll();
if (!$rows) jsonError(400, 'Товары не найдены.');

$total = 0.0;
foreach ($rows as $row) $total += (float)$row['price'] * (int)$cart[(int)$row['id']];

$pdo->beginTransaction();
try {
    $ins = $pdo->prepare("INSERT INTO orders (customer_name, phone, comment, total) VALUES (?, ?, ?, ?)");
    $ins->execute([$name, $phone, $comment ?: null, $total]);
    $orderId = (int)$pdo->lastInsertId();
    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, qty, price) VALUES (?, ?, ?, ?, ?)");
    foreach ($rows as $row) {
        $itemStmt->execute([$orderId, (int)$row['id'], $row['name'], (int)$cart[(int)$row['id']], (float)$row['price']]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    jsonError(500, 'Не удалось оформить заказ.');
}

http_response_code(201);
echo json_encode(['id' => $orderId, 'total' => $total], JSON_UNESCAPED_UNICODE);
