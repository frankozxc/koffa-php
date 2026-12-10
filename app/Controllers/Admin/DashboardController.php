<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Order;
use App\Models\Product;

class DashboardController {
    public function index(): void {
        requireAdmin();

        $counts = Product::counts();
        $productCount = $counts['total'];
        $activeCount = $counts['active'];
        $stats = Order::stats();
        $newOrders = $stats['newOrders'];
        $revenue = $stats['revenue'];
        $recent = $stats['recent'];

        include __DIR__ . '/../../Views/admin/dashboard.php';
    }
}
