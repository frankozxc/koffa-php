<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\Product;

class ProductController {
    public function index(): void {
        header('Content-Type: application/json; charset=utf-8');

        $category = trim((string)($_GET['cat'] ?? ''));
        $q = trim((string)($_GET['q'] ?? ''));
        $sort = (string)($_GET['sort'] ?? 'default');
        $maxRaw = trim((string)($_GET['max_price'] ?? ''));
        $maxPrice = ($maxRaw !== '' && is_numeric($maxRaw) && (float)$maxRaw > 0) ? (float)$maxRaw : null;

        $products = Product::search($category ?: null, $q ?: null, $sort, $maxPrice);
        foreach ($products as &$p) {
            $p['id'] = (int)$p['id'];
            $p['price'] = (float)$p['price'];
            $p['is_active'] = (int)$p['is_active'];
        }
        unset($p);

        echo json_encode([
            'products' => $products,
            'categories' => Product::categories(),
            'total' => count($products),
        ], JSON_UNESCAPED_UNICODE);
    }
}
