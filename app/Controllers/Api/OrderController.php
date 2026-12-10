<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\Order;
use App\Models\Product;
use Throwable;

class OrderController {
    public function store(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') $this->fail(405, 'Метод не поддерживается');

        $body = json_decode((string)file_get_contents('php://input'), true) ?: [];
        $name = trim((string)($body['name'] ?? ''));
        $phone = trim((string)($body['phone'] ?? ''));
        $comment = trim((string)($body['comment'] ?? ''));
        $itemsInput = $body['items'] ?? [];

        if ($name === '') $this->fail(400, 'Укажите имя.');
        if ($phone === '') $this->fail(400, 'Укажите телефон.');
        if (!is_array($itemsInput) || !$itemsInput) $this->fail(400, 'Корзина пустая.');

        $cart = [];
        foreach ($itemsInput as $item) {
            $id = (int)($item['id'] ?? 0);
            $qty = (int)($item['qty'] ?? 0);
            if ($id > 0 && $qty > 0) $cart[$id] = ($cart[$id] ?? 0) + $qty;
        }
        if (!$cart) $this->fail(400, 'Некорректная корзина.');

        $rows = Product::findActiveByIds(array_keys($cart));
        if (!$rows) $this->fail(400, 'Товары не найдены.');

        $items = [];
        $total = 0.0;
        foreach ($rows as $row) {
            $qty = (int)$cart[(int)$row['id']];
            $items[] = ['product' => $row, 'qty' => $qty];
            $total += (float)$row['price'] * $qty;
        }

        try {
            $orderId = Order::createWithItems($name, $phone, $comment ?: null, $items);
        } catch (Throwable $e) {
            $this->fail(500, 'Не удалось оформить заказ.');
        }

        http_response_code(201);
        echo json_encode(['id' => $orderId, 'total' => $total], JSON_UNESCAPED_UNICODE);
    }

    private function fail(int $status, string $message): never {
        http_response_code($status);
        echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
