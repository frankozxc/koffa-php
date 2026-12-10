<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Order;

class OrderController {
    public function index(): void {
        requireAdmin();

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            verifyCsrf();
            $allowed = ['new', 'processing', 'done', 'cancelled'];
            $status = (string)($_POST['status'] ?? '');
            if (in_array($status, $allowed, true)) {
                Order::updateStatus((int)($_POST['id'] ?? 0), $status);
                flash('success', 'Статус заказа обновлён.');
            }
            redirect('/admin/orders.php');
        }

        $filterStatus = (string)($_GET['status'] ?? '');
        if (!in_array($filterStatus, ['', 'new', 'processing', 'done', 'cancelled'], true)) $filterStatus = '';
        $filterQ = trim((string)($_GET['q'] ?? ''));

        $orders = Order::filtered($filterStatus, $filterQ);
        $itemsByOrder = [];
        foreach ($orders as $o) {
            $itemsByOrder[(int)$o['id']] = Order::items((int)$o['id']);
        }

        include __DIR__ . '/../../Views/admin/orders.php';
    }
}
