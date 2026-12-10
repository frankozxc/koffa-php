<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Product;

class ProductController {
    public function index(): void {
        requireAdmin();

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $this->handlePost();
            return;
        }

        $filterQ = trim((string)($_GET['q'] ?? ''));
        $filterCat = trim((string)($_GET['cat'] ?? ''));
        $filterStatus = (string)($_GET['status'] ?? 'all');
        if (!in_array($filterStatus, ['all', 'active', 'inactive'], true)) $filterStatus = 'all';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 8;

        $result = Product::paginated($filterQ, $filterCat, $filterStatus, $page, $perPage);
        $products = $result['items'];
        $total = $result['total'];
        $totalPages = $result['totalPages'];
        $page = $result['page'];

        $edit = null;
        if (!empty($_GET['edit'])) {
            $edit = Product::find((int)$_GET['edit']);
        }

        $categoriesForFilter = Product::allCategories();
        $pagerBase = [];
        if ($filterQ !== '') $pagerBase['q'] = $filterQ;
        if ($filterCat !== '') $pagerBase['cat'] = $filterCat;
        if ($filterStatus !== 'all') $pagerBase['status'] = $filterStatus;

        include __DIR__ . '/../../Views/admin/products.php';
    }

    private function handlePost(): void {
        verifyCsrf();
        $action = $_POST['action'] ?? '';

        if ($action === 'create' || $action === 'update') {
            $data = [
                trim((string)($_POST['name'] ?? '')),
                trim((string)($_POST['description'] ?? '')),
                max(0, (float)($_POST['price'] ?? 0)),
                trim((string)($_POST['category'] ?? 'Другое')) ?: 'Другое',
                trim((string)($_POST['emoji'] ?? '☕')) ?: '☕',
                trim((string)($_POST['image_url'] ?? '')) ?: null,
                isset($_POST['is_active']) ? 1 : 0,
            ];
            if ($action === 'create') {
                Product::create($data);
                flash('success', 'Товар добавлен.');
            } else {
                Product::update((int)($_POST['id'] ?? 0), $data);
                flash('success', 'Товар обновлён.');
            }
            redirect('/admin/products.php');
        }

        if ($action === 'delete') {
            Product::delete((int)($_POST['id'] ?? 0));
            flash('success', 'Товар удалён.');
            redirect('/admin/products.php');
        }

        if ($action === 'toggle') {
            Product::toggleActive((int)($_POST['id'] ?? 0));
            redirect('/admin/products.php');
        }

        redirect('/admin/products.php');
    }
}
